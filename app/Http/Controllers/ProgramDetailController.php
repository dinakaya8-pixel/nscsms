<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\ProgramDetail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class ProgramDetailController extends Controller
{
    public function show(string $slug): View
    {
        $cleanSlug = Str::slug($slug);
        $detail = ProgramDetail::query()->where('slug', $cleanSlug)->first();

        if (! $detail) {
            $program = Program::query()->get()->first(
                fn (Program $program): bool => Str::slug($program->code ?: $program->title) === $cleanSlug
            );

            $detail = $program?->ensureProgramDetail();
        }

        if (! $detail) {
            $detail = new ProgramDetail([
                'slug' => $cleanSlug,
                'code' => strtoupper($cleanSlug),
                'title' => strtoupper($cleanSlug).' Program',
                'banner_subtitle' => 'Academic program information at Northern Samar Colleges (NSC).',
                'banner_image' => 'images/nsc-people.jpg',
                'overview' => 'Program details are being prepared by Northern Samar Colleges.',
                'majors_callout_title' => 'Northern Samar Colleges (NSC) offers the following majors and specializations:',
                'majors' => [],
                'head_name' => 'Program Head',
                'head_role' => 'Academic Program',
                'contact_location' => 'Northern Samar Colleges',
                'program_faqs' => [],
                'updates' => [],
            ]);
        }

        return view('programs.show', [
            'detail' => $detail,
        ]);
    }

    public function save(Request $request): RedirectResponse
    {
        $programId = $request->integer('program_id');
        $linkedProgram = $programId > 0 ? Program::query()->find($programId) : null;
        $linkedProgram ??= Program::query()
            ->whereRaw('LOWER(code) = ?', [mb_strtolower((string) $request->input('code'))])
            ->first();

        $request->merge([
            'slug' => Str::slug((string) $request->input('slug')),
        ]);

        $cleanSlug = $request->string('slug')->toString();
        $existing = $linkedProgram?->programDetail()->first()
            ?? ProgramDetail::query()->where('slug', $cleanSlug)->first();

        $validated = $request->validate([
            'program_id' => ['nullable', 'integer', 'exists:programs,id'],
            'slug' => ['required', 'string', 'max:120', Rule::unique('program_details', 'slug')->ignore($existing?->id)],
            'code' => ['required', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:255'],
            'banner_subtitle' => ['nullable', 'string', 'max:500'],
            'banner_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'overview' => ['required', 'string'],
            'majors_callout_title' => ['nullable', 'string', 'max:255'],
            'majors_submitted' => ['sometimes', 'in:1'],
            'majors' => ['sometimes', 'array'],
            'majors.*' => ['array:title,description,faqs'],
            'majors.*.title' => ['required', 'string', 'max:255'],
            'majors.*.description' => ['nullable', 'string'],
            'majors.*.faqs' => ['sometimes', 'array'],
            'majors.*.faqs.*' => ['array:question,intro,bullets_input,answer'],
            'majors.*.faqs.*.question' => ['required', 'string', 'max:500'],
            'majors.*.faqs.*.intro' => ['nullable', 'string'],
            'majors.*.faqs.*.bullets_input' => ['nullable', 'string'],
            'majors.*.faqs.*.answer' => ['nullable', 'string'],
            'majors_lines' => ['nullable', 'string'],
            'head_name' => ['nullable', 'string', 'max:255'],
            'head_role' => ['nullable', 'string', 'max:255'],
            'head_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:120'],
            'contact_location' => ['nullable', 'string', 'max:255'],
            'program_faqs_json' => ['nullable', 'json'],
            'majors_json' => ['nullable', 'json'],
            'updates_json' => ['nullable', 'json'],
            'update_images' => ['nullable', 'array'],
            'update_images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $linkedProgram ??= Program::query()
            ->whereRaw('LOWER(code) = ?', [mb_strtolower($validated['code'])])
            ->first();
        $existing ??= $linkedProgram?->programDetail()->first()
            ?? ProgramDetail::query()->where('slug', $cleanSlug)->first();

        if ($request->exists('majors_submitted') || $request->exists('majors')) {
            $majors = $this->normalizeMajors($validated['majors'] ?? []);
        } else {
            $majorsJson = $validated['majors_json'] ?? '';
            $majorsLines = $validated['majors_lines'] ?? '';
            $majors = $this->decodeJsonOrFallback(
                $majorsJson,
                $existing?->majors ?? [],
                $this->majorsFromLines($majorsLines),
                'majors_json',
                $request->exists('majors_json') || $request->exists('majors_lines')
            );
        }
        $programFaqs = $this->decodeJsonOrFallback(
            $validated['program_faqs_json'] ?? '',
            $existing?->program_faqs ?? [],
            [],
            'program_faqs_json',
            $request->exists('program_faqs_json')
        );
        $updates = $this->decodeJsonOrFallback(
            $validated['updates_json'] ?? '',
            $existing?->updates ?? [],
            [],
            'updates_json',
            $request->exists('updates_json')
        );

        $pathsToDelete = [];
        $bannerImage = $existing?->banner_image
            ?? $linkedProgram?->image_path
            ?? 'images/nsc-people.jpg';
        if ($request->hasFile('banner_image')) {
            $bannerImage = $this->storeImage($request->file('banner_image'), 'program-details/banners');
            $pathsToDelete[] = $existing?->banner_image;
        }

        $headPhoto = $existing?->head_photo;
        if ($request->hasFile('head_photo')) {
            $headPhoto = $this->storeImage($request->file('head_photo'), 'program-details/heads');
            $pathsToDelete[] = $existing?->head_photo;
        }

        foreach ($updates as $index => $update) {
            if (! is_array($update)) {
                throw ValidationException::withMessages([
                    'updates_json' => 'Each program update must be a JSON object.',
                ]);
            }

            $sourceIndex = array_key_exists('_source_index', $update)
                ? $update['_source_index']
                : $index;
            unset($update['_source_index']);
            $oldImage = is_int($sourceIndex) && $sourceIndex >= 0
                ? ($existing?->updates[$sourceIndex]['image'] ?? null)
                : null;
            $uploadedImage = $request->file("update_images.{$index}");

            if ($uploadedImage instanceof UploadedFile) {
                $update['image'] = $this->storeImage($uploadedImage, 'program-details/updates');
                $pathsToDelete[] = $oldImage;
            } elseif ($oldImage) {
                $update['image'] = $oldImage;
            } else {
                unset($update['image']);
            }

            $updates[$index] = $update;
        }

        foreach ($request->file('update_images', []) as $index => $uploadedImage) {
            if ($uploadedImage instanceof UploadedFile && ! array_key_exists($index, $updates)) {
                throw ValidationException::withMessages([
                    'update_images' => 'Each update image must correspond to an update card.',
                ]);
            }
        }

        $detail = $existing ?? new ProgramDetail;
        $detail->fill([
            'program_id' => $linkedProgram?->id ?? $existing?->program_id,
            'slug' => $cleanSlug,
            'code' => strtoupper($validated['code']),
            'title' => $validated['title'],
            'banner_subtitle' => $validated['banner_subtitle'] ?? null,
            'banner_image' => $bannerImage,
            'overview' => $validated['overview'],
            'majors_callout_title' => $validated['majors_callout_title'] ?? null,
            'majors' => $majors,
            'head_name' => $validated['head_name'] ?? null,
            'head_role' => $validated['head_role'] ?? null,
            'head_photo' => $headPhoto,
            'contact_email' => $validated['contact_email'] ?? null,
            'contact_phone' => $validated['contact_phone'] ?? null,
            'contact_location' => $validated['contact_location'] ?? null,
            'program_faqs' => $programFaqs,
            'updates' => $updates,
        ]);
        $detail->save();

        foreach ($pathsToDelete as $path) {
            $this->deleteStoredImage($path);
        }

        return back()->with('success', 'Program page details saved.');
    }

    public function destroy(ProgramDetail $programDetail): RedirectResponse
    {
        $programDetail->delete();

        return back()->with('success', 'Program page record deleted.');
    }

    private function majorsFromLines(string $raw): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
        $items = [];

        foreach ($lines as $line) {
            $clean = trim($line);
            if ($clean !== '') {
                $items[] = [
                    'title' => $clean,
                    'description' => '',
                    'faqs' => [],
                ];
            }
        }

        return $items;
    }

    private function normalizeMajors(array $majors): array
    {
        $normalizedMajors = [];

        foreach ($majors as $major) {
            $faqs = [];

            foreach ($major['faqs'] ?? [] as $faq) {
                $bulletLines = preg_split('/\r\n|\r|\n/', $faq['bullets_input'] ?? '') ?: [];
                $normalizedFaq = [
                    'question' => trim($faq['question']),
                    'intro' => trim($faq['intro'] ?? ''),
                    'bullets' => array_values(array_filter(
                        array_map('trim', $bulletLines),
                        fn (string $bullet): bool => $bullet !== ''
                    )),
                ];

                if (is_string($faq['answer'] ?? null)) {
                    $normalizedFaq['answer'] = $faq['answer'];
                }

                $faqs[] = $normalizedFaq;
            }

            $normalizedMajors[] = [
                'title' => trim($major['title']),
                'description' => trim($major['description'] ?? ''),
                'faqs' => $faqs,
            ];
        }

        return $normalizedMajors;
    }

    private function decodeJsonOrFallback(
        string $raw,
        array $current,
        array $lineFallback,
        string $field,
        bool $clearIfBlank = false
    ): array {
        $trimmed = trim($raw);
        if ($trimmed === '') {
            return $lineFallback !== [] ? $lineFallback : ($clearIfBlank ? [] : $current);
        }

        $decoded = json_decode($trimmed, true);
        if (! is_array($decoded) || ! array_is_list($decoded)) {
            throw ValidationException::withMessages([
                $field => 'The value must be a JSON array.',
            ]);
        }

        return $decoded;
    }

    private function storeImage(UploadedFile $file, string $directory): string
    {
        $path = Storage::disk('public')->putFile($directory, $file);

        if (! is_string($path)) {
            throw new RuntimeException('The uploaded program image could not be stored.');
        }

        return 'storage/'.$path;
    }

    private function deleteStoredImage(?string $path): void
    {
        if (Str::startsWith($path ?? '', 'storage/')) {
            Storage::disk('public')->delete(Str::after($path, 'storage/'));
        }
    }
}
