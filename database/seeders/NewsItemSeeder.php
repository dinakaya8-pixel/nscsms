<?php

namespace Database\Seeders;

use App\Models\NewsItem;
use Illuminate\Database\Seeder;

class NewsItemSeeder extends Seeder
{
    public function run(): void
    {
        NewsItem::updateOrCreate([
            'title' => '3 Days to Go, NSC Students! The Countdown to a New Semester Begins!',
        ], [
            'excerpt' => 'The excitement is building as Northern Samar Colleges prepares to welcome students for a new semester.',
            'body' => "Get ready for another exciting semester at Northern Samar Colleges.\n\n**Important:** Students should review their schedules and prepare for enrollment.\n\n- Check your student portal\n- Confirm your class schedule\n- Contact your department for questions\n\n**Before your first day:**\n\n- Bring your required documents\n- Review your classroom assignments\n- Keep your student portal details available\n\n#NSC #NewSemester",
            'category' => 'Announcement',
            'image_path' => 'images/news-featured.jpg',
            'is_featured' => true,
            'published_date' => '2026-12-11',
            'expires_at' => null,
        ]);

        NewsItem::updateOrCreate([
            'title' => 'Local Industry Partners Promote Cybersecurity Awareness Among IT Students',
        ], [
            'excerpt' => 'DICT and local industry partners held a practical cybersecurity seminar for NSC IT students.',
            'body' => "Local industry partners joined DICT in promoting cybersecurity awareness among IT students.\n\n**Key topics covered:**\n\n- Creating strong and unique passwords\n- Recognizing suspicious messages and links\n- Protecting personal and school accounts\n- Reporting possible online threats\n\nThe seminar gave students practical ways to stay safer online and protect their digital information.\n\n#Cybersecurity #ITStudents",
            'category' => 'Community Updates',
            'image_path' => 'images/placeholder.png',
            'is_featured' => false,
            'published_date' => '2026-12-10',
            'expires_at' => null,
        ]);

        NewsItem::updateOrCreate([
            'title' => 'NSC Students Showcase Creativity and Community Spirit',
        ], [
            'excerpt' => 'Students highlighted their talents through collaborative activities that celebrate creativity and service.',
            'body' => "Northern Samar Colleges students showcased their creativity and community spirit through collaborative activities.\n\n**Highlights from the activity:**\n\n- Student-led presentations and performances\n- Creative projects inspired by local culture\n- Teamwork and service-oriented initiatives\n\nThe activity encouraged students to share their talents while strengthening their connection with the NSC community.\n\n#NSCCommunity #StudentLife",
            'category' => 'News',
            'image_path' => 'images/nsc-people.jpg',
            'is_featured' => false,
            'published_date' => '2026-12-09',
            'expires_at' => null,
        ]);

        NewsItem::updateOrCreate([
            'title' => 'Campus Reminders for a Smooth Start of the Semester',
        ], [
            'excerpt' => 'A quick checklist of campus reminders to help students prepare for the first week of classes.',
            'body' => "A smooth semester starts with a little preparation.\n\n**Please remember to:**\n\n- Check your official class schedule\n- Complete enrollment requirements on time\n- Follow campus announcements and posted schedules\n- Keep your student identification and portal details available\n\n**For questions:** Contact your department or the appropriate NSC office for guidance.\n\n#NSC #CampusReminders",
            'category' => 'Announcement',
            'image_path' => 'images/placeholder.png',
            'is_featured' => false,
            'published_date' => '2026-12-08',
            'expires_at' => null,
        ]);
    }
}
