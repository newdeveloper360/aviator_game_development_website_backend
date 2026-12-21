<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Faq;
use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AviatorContentSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->addPages();
            $this->addBlogs();
            $this->addFaqs();
        });
    }

    private function addPages(): void
    {
        $pages = [
            'home' => [
                'title' => 'Aviator Game Development',
                'meta_description' => 'Build a custom or white label Aviator-style game with branded player screens, real-time rounds, and the tools your operators need.',
                'content' => '<h2>Plan your Aviator game</h2><p>Decide whether you need a complete build, a white label launch, or help with an existing game. We scope the player interface, round experience, platform integration, and reporting around that goal.</p>',
            ],
            'about-us' => [
                'title' => 'About Aviator Game Development',
                'meta_description' => 'We design and build Aviator-style games for operators and platform teams.',
                'content' => '<h2>How we work</h2><p>We start with a playable round so you can review the aircraft artwork, multiplier display, and player controls together. That review informs the rest of the build, from how the game connects to your platform to what operators see after a round ends.</p>',
            ],
            'service' => [
                'title' => 'Aviator Game Development Services',
                'meta_description' => 'Choose a complete build, a white label setup, or focused work on a game you already operate.',
                'content' => '<h2>Choose the right development scope</h2><p>A custom build makes sense when you want your own player flows and visual identity. A white label project starts with an agreed configuration and adapts it to your brand. If you already run a game, we can scope interface work, platform APIs, or operator reporting separately.</p>',
            ],
            'team' => [
                'title' => 'The Aviator Game Development Team',
                'meta_description' => 'Flight design, player experience, platform engineering, and launch testing all contribute to the finished game.',
                'content' => '<h2>From design to launch review</h2><p>Design and engineering review the same playable build. Testing then checks what players see when rounds change, a connection drops, or a screen size changes. These reviews give the platform team a clear handover checklist.</p>',
            ],
            'contact-us' => [
                'title' => 'Contact Aviator Game Development',
                'meta_description' => 'Tell us what you want to build, adapt, or integrate.',
                'content' => '<h2>Get a development quote</h2><p>Use the inquiry form to share your goals and a phone number we can use to contact you. If the project is already underway, mention which parts are ready and where you need help.</p>',
            ],
            'faq' => [
                'title' => 'Aviator Game Development FAQs',
                'meta_description' => 'Answers about build options, branding, device support, integration, and launch planning.',
                'content' => '<h2>Before you start a project</h2><p>Decisions about your target devices, account system, and operator reports affect the development scope. Use the questions below to decide what details to include when you contact us.</p>',
            ],
        ];

        foreach ($pages as $slug => $page) {
            Page::query()->firstOrCreate(['slug' => $slug], $page + [
                'meta_title' => $page['title'],
            ]);
        }
    }

    private function addBlogs(): void
    {
        $articles = [
            'plan-a-custom-aviator-game' => [
                'title' => 'How to Plan a Custom Aviator Game',
                'short_description' => 'A project brief should cover player controls, platform integration, reporting, and launch checks.',
                'content' => <<<'HTML'
                    <h2>Start with the player flow</h2>
                    <p>Describe what players should see before entry closes, during flight, and after a round ends. List the devices you want to support and review an early prototype on the smallest screen in that list.</p>
                    <h2>Define the platform handoff</h2>
                    <p>Identify which team owns accounts, game sessions, and player records. Agree on the information the game needs at launch and what the platform needs back when a round finishes.</p>
                    <h2>Decide how you will review the build</h2>
                    <p>Ask operators which round, player, and bet records they use when reviewing an issue. Add launch checks for reconnects, recent results, and any reports the platform team needs on day one.</p>
                    HTML,
            ],
            'aviator-mobile-interface-review' => [
                'title' => 'Reviewing an Aviator Game on Mobile',
                'short_description' => 'Test round status, touch controls, and connection recovery before approving a mobile player interface.',
                'content' => <<<'HTML'
                    <h2>Make the current round easy to read</h2>
                    <p>Check that players can distinguish the entry window, active flight, and final result at a glance. Keep the multiplier and round status readable when the device is in portrait mode.</p>
                    <h2>Try the controls on real devices</h2>
                    <p>Check tap targets, spacing, and disabled states on the browsers your audience uses. Review the interface during a complete round, when feedback and layouts change.</p>
                    <h2>Test returning to the game</h2>
                    <p>Switch apps during flight and come back after the round. The interface should show the current round state and recent result clearly after a connection change or background tab.</p>
                    HTML,
            ],
        ];

        foreach ($articles as $slug => $article) {
            Blog::query()->firstOrCreate(['slug' => $slug], $article + [
                'meta_title' => $article['title'].' | Aviator Game Development',
                'meta_description' => $article['short_description'],
            ]);
        }
    }

    private function addFaqs(): void
    {
        if (Faq::query()->exists()) {
            return;
        }

        $questions = [
            'What is the difference between a custom build and a white label setup?' => 'A custom build starts with your own game requirements and visual identity. A white label setup adapts an agreed configuration to your brand and platform.',
            'Can you work with an existing Aviator game?' => 'Yes. You can scope work on an existing player interface, platform integration, or operator dashboard without commissioning a full rebuild.',
            'Does the game work in mobile browsers?' => 'We agree on supported devices and browsers during planning. The launch review can cover touch controls, round readability, and recovery after a connection change.',
            'What can operators review in the admin panel?' => 'The reporting scope can include round results, player activity, bets, and cash-out records. We agree on which details operators need during planning.',
            'What determines the cost and delivery timeline?' => 'Both depend on the artwork, player interface, platform integrations, reporting, and testing you need. Share your project brief so we can scope the work before quoting.',
        ];

        $order = 0;
        foreach ($questions as $question => $answer) {
            Faq::query()->create([
                'question' => $question,
                'answer' => $answer,
                'sort_order' => ++$order,
                'is_active' => true,
            ]);
        }
    }
}
