<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Board of Trustees')
            ->assertSee('Registered members')
            ->assertSee('Akeem Olayiwola')
            ->assertSee('Global President, TAMPAN')
            ->assertSee('tp-president.png')
            ->assertSee('National Executive')
            ->assertSee('Central Executive')
            ->assertSee('State Executive Teams')
            ->assertSee('at TAMPAN.')
            ->assertSee('Browse by location')
            ->assertSee('Original members')
            ->assertSee('Guilds')
            ->assertSee('Our history');
    }

    public function test_homepage_shows_database_bot_members_and_live_metrics(): void
    {
        $countryId = DB::table('countries')->insertGetId([
            'country_code' => 'NG',
            'name' => 'Nigeria',
        ]);
        $stateId = DB::table('states')->insertGetId([
            'country_id' => $countryId,
            'name' => 'Oyo',
        ]);
        $createMember = static function (string $name, string $email, ?string $avatar) use ($countryId, $stateId): int {
            return DB::table('members')->insertGetId([
                'country_id' => $countryId,
                'state_id' => $stateId,
                'name' => $name,
                'email' => $email,
                'avatar' => $avatar,
            ]);
        };

        $chairpersonId = $createMember('Amina Balogun', 'amina@example.test', 'assets/img/team/team-1.jpg');
        $trusteeId = $createMember('Chidi Nwosu', 'chidi@example.test', null);
        $regularMemberId = $createMember('Musa Okoro', 'musa@example.test', 'assets/img/team/team-2.jpg');

        $botOfficeId = DB::table('offices')->insertGetId(['title' => 'BOT Chairperson']);
        $trusteeOfficeId = DB::table('offices')->insertGetId(['title' => 'Board of Trustees Member']);
        $regularOfficeId = DB::table('offices')->insertGetId(['title' => 'State Secretary']);

        DB::table('member_office')->insert([
            ['member_id' => $chairpersonId, 'office_id' => $botOfficeId],
            ['member_id' => $trusteeId, 'office_id' => $trusteeOfficeId],
            ['member_id' => $regularMemberId, 'office_id' => $regularOfficeId],
        ]);

        $response = $this->get('/');
        $content = $response->assertOk()
            ->assertSee('Amina Balogun')
            ->assertSee('BOT Chairperson')
            ->assertSee('Chidi Nwosu')
            ->assertSee('Board of Trustees Member')
            ->assertSee('AN')
            ->assertSee('data-metric="members"', false)
            ->assertSee('data-metric="states"', false)
            ->assertSee('data-metric="countries"', false)
            ->assertSee('data-metric="bot-members"', false)
            ->getContent();

        $this->assertSame(2, substr_count($content, 'class="trustee-card"'));
        $this->assertMatchesRegularExpression('/data-metric="members">\s*<strong>3<\/strong>/', $content);
        $this->assertMatchesRegularExpression('/data-metric="states">\s*<strong>1<\/strong>/', $content);
        $this->assertMatchesRegularExpression('/data-metric="countries">\s*<strong>1<\/strong>/', $content);
        $this->assertMatchesRegularExpression('/data-metric="bot-members">\s*<strong>2<\/strong>/', $content);
    }

    public function test_about_page_renders_without_a_national_executive_record(): void
    {
        $this->get('/about')
            ->assertOk()
            ->assertSee('Theatre Arts and Motion Pictures Practitioners Association of Nigeria')
            ->assertSee('Our purpose')
            ->assertSee('1950s')
            ->assertSee('Ajani Ogun')
            ->assertSee('not the founding date of the association')
            ->assertSee('National executive profiles will be displayed here soon.');
    }
}
