<?php

namespace Tests\Feature\Jobs;

use App\Jobs\NotifyAdminsOfNewUser;
use App\Mail\NewUserRegistered;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Laravel\Fortify\Features;
use Tests\TestCase;

class NotifyAdminsOfNewUserTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_queues_the_admin_notification_job()
    {
        $this->skipUnlessFortifyHas(Features::registration());

        Queue::fake();

        $this->post(route('register.store'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        Queue::assertPushed(
            NotifyAdminsOfNewUser::class,
            fn (NotifyAdminsOfNewUser $job) => $job->user->email === 'test@example.com',
        );
    }

    public function test_the_job_emails_every_configured_admin()
    {
        Mail::fake();
        config()->set('mail.admin_addresses', ['admin@example.com', 'owner@example.com']);

        $user = User::factory()->create();

        (new NotifyAdminsOfNewUser($user))->handle();

        Mail::assertSent(NewUserRegistered::class, 2);
        Mail::assertSent(NewUserRegistered::class, fn (NewUserRegistered $mail) => $mail->hasTo('admin@example.com'));
        Mail::assertSent(NewUserRegistered::class, fn (NewUserRegistered $mail) => $mail->hasTo('owner@example.com'));
    }

    public function test_the_job_sends_nothing_when_no_admins_are_configured()
    {
        Mail::fake();
        config()->set('mail.admin_addresses', []);

        (new NotifyAdminsOfNewUser(User::factory()->create()))->handle();

        Mail::assertNothingSent();
    }
}
