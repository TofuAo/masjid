<?php

namespace Tests\Feature;

use App\Livewire\Announcements\Index as AnnouncementIndex;
use App\Livewire\Contact;
use App\Livewire\Dashboard;
use App\Livewire\Notifications\Index as NotificationIndex;
use App\Models\Announcement;
use App\Models\ContactMessage;
use App\Models\UserNotification;
use Livewire\Livewire;
use Tests\AppTestCase;

class CommunicationTest extends AppTestCase
{
    private function publish(string $audience = 'students', string $status = 'diterbitkan', string $title = 'Cuti Hari Raya'): void
    {
        Livewire::test(AnnouncementIndex::class)->call('create')
            ->set('title', $title)->set('content', 'Kelas cuti seminggu.')->set('audience', $audience)->set('status', $status)
            ->call('save');
    }

    public function test_published_announcement_reaches_only_its_audience_and_notifies_them(): void
    {
        $student = $this->makeUser('student');
        $teacher = $this->makeUser('teacher');
        $this->makeUser('student', ['status' => 'menunggu']);

        $this->actingAs($this->makeUser('admin'));
        $this->publish('students');

        $this->actingAs($student);
        Livewire::test(AnnouncementIndex::class)->assertSee('Cuti Hari Raya');
        Livewire::test(Dashboard::class)->assertSee('Cuti Hari Raya');

        $this->actingAs($teacher);
        Livewire::test(AnnouncementIndex::class)->assertDontSee('Cuti Hari Raya');

        $this->assertSame(1, UserNotification::where('user_id', $student->id)->count());
        $this->assertSame(0, UserNotification::where('user_id', $teacher->id)->count());
        $this->assertSame(1, UserNotification::count()); // the pending student is not notified
    }

    public function test_drafts_are_hidden_from_non_admins_and_only_admin_can_manage(): void
    {
        $student = $this->makeUser('student');
        $admin = $this->makeUser('admin');

        $this->actingAs($admin);
        $this->publish('all', 'draf', 'Draf Rahsia');
        Livewire::test(AnnouncementIndex::class)->assertSee('Draf Rahsia');
        $this->assertSame(0, UserNotification::count());

        $this->actingAs($student);
        Livewire::test(AnnouncementIndex::class)->assertDontSee('Draf Rahsia')->call('create')->assertForbidden();
    }

    public function test_publishing_twice_notifies_only_once(): void
    {
        $student = $this->makeUser('student');
        $this->actingAs($this->makeUser('admin'));
        $this->publish('students');

        $a = Announcement::first();
        Livewire::test(AnnouncementIndex::class)->call('edit', $a->id)->set('title', 'Cuti Dikemas Kini')->call('save');

        $this->assertSame(1, UserNotification::where('user_id', $student->id)->count());
    }

    public function test_notifications_can_be_opened_and_marked_read_only_by_the_owner(): void
    {
        $me = $this->makeUser('student');
        $other = $this->makeUser('student');
        $a = UserNotification::create(['user_id' => $me->id, 'title' => 'Satu']);
        UserNotification::create(['user_id' => $me->id, 'title' => 'Dua']);
        $foreign = UserNotification::create(['user_id' => $other->id, 'title' => 'Orang Lain']);

        $this->actingAs($me);
        Livewire::test(NotificationIndex::class)->assertSee('Satu')->assertDontSee('Orang Lain')
            ->call('open', $a->id)
            ->call('open', $foreign->id)->assertNotFound();

        $this->assertNotNull($a->fresh()->read_at);
        $this->assertSame(1, UserNotification::where('user_id', $me->id)->whereNull('read_at')->count());

        Livewire::test(NotificationIndex::class)->call('markAll');
        $this->assertSame(0, UserNotification::where('user_id', $me->id)->whereNull('read_at')->count());
        $this->assertNull($foreign->fresh()->read_at);
    }

    public function test_bell_shows_the_unread_count_in_the_header(): void
    {
        $me = $this->makeUser('student');
        foreach (['A', 'B', 'C'] as $t) {
            UserNotification::create(['user_id' => $me->id, 'title' => $t]);
        }

        $this->actingAs($me)->get('/utama')->assertOk()->assertSee('bg-red-600')->assertSeeInOrder(['Notifikasi', '3']);
    }

    public function test_contact_message_reaches_admins_who_can_mark_it_read(): void
    {
        $admin = $this->makeUser('admin');
        $student = $this->makeUser('student', ['nama' => 'Murid Bertanya']);

        $this->actingAs($student);
        Livewire::test(Contact::class)->set('subject', 'Soalan yuran')->set('message', 'Bila tarikh akhir?')->call('send')->assertSet('sent', true);
        $this->assertSame(1, ContactMessage::count());
        $this->assertSame(1, UserNotification::where('user_id', $admin->id)->count());
        Livewire::test(Contact::class)->call('markRead', 1)->assertForbidden();

        $this->actingAs($admin);
        Livewire::test(Contact::class)->assertSee('Soalan yuran')->assertSee('Murid Bertanya')->call('markRead', ContactMessage::first()->id);
        $this->assertNotNull(ContactMessage::first()->read_at);
    }

    public function test_contact_needs_subject_and_message(): void
    {
        $this->actingAs($this->makeUser('student'));
        Livewire::test(Contact::class)->call('send')->assertHasErrors(['subject', 'message']);
    }

    public function test_help_page_opens_for_everyone_approved(): void
    {
        $this->actingAs($this->makeUser('student'))->get('/bantuan')->assertOk()->assertSee('Bagaimana untuk log masuk?');
    }
}