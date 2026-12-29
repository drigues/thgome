<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Geral
            'site_name' => 'Thiago Rodrigues',
            'site_tagline' => 'Software Designer, Product Engineer · Design + Code',
            'site_description' => 'Software Designer and Product Engineer with 10+ years in product design. I take digital products from idea to production: UX, code, deploy and growth.',
            'contact_email' => 'hello@thgo.me',
            'contact_phone' => '+351 912 345 678',
            'address' => 'Lisbon, Portugal',

            // Redes Sociais
            'social_instagram' => 'https://instagram.com/thgo.design',
            'social_linkedin' => 'https://linkedin.com/in/thiagorodrigues',
            'social_github' => 'https://github.com/thgo',
            'social_behance' => 'https://behance.net/thgo',
            'social_dribbble' => 'https://dribbble.com/thgo',

            // Homepage
            'hero_title' => 'Software Designer.',
            'hero_secondary_title' => 'Product Engineer.',
            'hero_subtitle' => 'I design, build and ship digital products, from the first sketch to live.',
            'hero_cta_text' => 'View Work',

            // Sobre
            'about_title' => 'Designer. Builder.<br>Systems thinker.',
            'about_text' => '<p>I\'m Thiago Rodrigues, a Software Designer and Product Engineer with 10+ years of experience in product and software design.</p><p>For many years I\'ve led end-to-end design for enterprise SaaS, fintech and healthcare platforms, shipping products used by thousands of people. From there, my work grew into engineering, covering the whole process: research, interface, front end, back end, testing and QA, deploy and SEO, all in one AI-native&nbsp;workflow.</p><p>Based in Portugal, working with teams and founders across Europe, the UK and&nbsp;the&nbsp;US.</p>',

            // SEO
            'seo_title_suffix' => '— Software Designer, Product Engineer',
            'job_title' => 'Software Designer, Product Engineer',
            'google_analytics_id' => '',
        ];

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }
    }
}
