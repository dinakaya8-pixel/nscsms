<?php

namespace App\Http\Requests;

use App\Models\BasicEducationLevel;
use App\Models\Program;
use App\Models\SeniorHighTrack;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Validation\Validator;

class StoreContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'student_type' => ['required', 'string', 'in:college,basic_education,prospective'],
            'id_number' => ['nullable', 'string', 'max:100'],
            'year_level' => ['nullable', 'string', 'max:100'],
            'basic_education_stage' => ['nullable', 'string', 'in:early_childhood,elementary,junior_high,senior_high'],
            'course' => ['nullable', 'string', 'max:100'],
            'subject' => ['required', 'string', 'in:admissions,registrar,accounting,osa,president'],
            'message' => ['required', 'string', 'max:5000'],
            'website' => ['nullable', 'string', 'max:0'],
            'form_started_at' => ['required', 'string'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny([
                    'form_started_at',
                    'student_type',
                    'basic_education_stage',
                    'year_level',
                    'course',
                ])) {
                    return;
                }

                $this->validateStudentDetails($validator);

                $encryptedTimestamp = $this->input('form_started_at');
                if (! is_string($encryptedTimestamp)) {
                    $validator->errors()->add('form_started_at', 'Please refresh the page and submit the form again.');

                    return;
                }

                try {
                    $timestamp = Crypt::decryptString($encryptedTimestamp);
                } catch (DecryptException) {
                    $validator->errors()->add('form_started_at', 'Please refresh the page and submit the form again.');

                    return;
                }

                if (! ctype_digit($timestamp)) {
                    $validator->errors()->add('form_started_at', 'Please refresh the page and submit the form again.');

                    return;
                }

                $startedAt = (int) $timestamp;
                $secondsSinceStart = now()->getTimestamp() - $startedAt;

                if ($secondsSinceStart < 2 || $secondsSinceStart > 1800) {
                    $validator->errors()->add(
                        'form_started_at',
                        'Please wait a moment before submitting the form.',
                    );
                }
            },
        ];
    }

    private function validateStudentDetails(Validator $validator): void
    {
        $studentType = $this->input('student_type');
        $stage = $this->input('basic_education_stage');
        $yearLevel = $this->input('year_level');
        $course = $this->input('course');

        if ($studentType === 'basic_education') {
            if (! is_string($stage) || ! is_string($yearLevel)) {
                $validator->errors()->add('basic_education_stage', 'Select a basic education stage and level.');

                return;
            }

            $validLevel = BasicEducationLevel::query()
                ->where('stage', $stage)
                ->where('name', $yearLevel)
                ->exists();

            if (! $validLevel) {
                $validator->errors()->add('year_level', 'Select a valid basic education level.');

                return;
            }

            if ($stage === 'senior_high' && is_string($course) && $course !== 'na') {
                $validTrack = SeniorHighTrack::query()
                    ->where('name', $course)
                    ->exists();

                if (! $validTrack) {
                    $validator->errors()->add('course', 'Select a valid academic track.');
                }
            }

            return;
        }

        if ($studentType === 'college' && is_string($course) && $course !== 'na') {
            $validCourse = Program::query()
                ->where('code', $course)
                ->exists();

            if (! $validCourse) {
                $validator->errors()->add('course', 'Select a valid college course.');
            }
        }
    }

    protected function prepareForValidation(): void
    {
        $email = $this->input('email');

        if (is_string($email)) {
            $this->merge(['email' => Str::lower(trim($email))]);
        }
    }
}
