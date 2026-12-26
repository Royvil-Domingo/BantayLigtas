<?php

namespace Tests\Feature;

use Tests\TestCase;

class UiComponentsTest extends TestCase
{
    public function test_badge_variants_and_sizes_render_expected_classes(): void
    {
        $success = $this->blade('<x-ui.badge variant="success">Available</x-ui.badge>');
        $success->assertSee('border-success-border bg-success-subtle text-success-text', false);

        $unknown = $this->blade('<x-ui.badge variant="unknown">Example</x-ui.badge>');
        $unknown->assertSee('border-line-strong bg-surface-muted text-ink-secondary', false);

        $small = $this->blade('<x-ui.badge size="sm">Planned</x-ui.badge>');
        $small->assertSee('uppercase tracking-wide', false);
    }

    public function test_alert_roles_follow_variant_and_announce_setting(): void
    {
        $danger = $this->blade('<x-ui.alert variant="danger">Fake error.</x-ui.alert>');
        $danger->assertSee('role="alert"', false);

        $info = $this->blade('<x-ui.alert variant="info">Fake information.</x-ui.alert>');
        $info->assertSee('role="status"', false);

        $quiet = $this->blade('<x-ui.alert variant="warning" :announce="false">Fake notice.</x-ui.alert>');
        $quiet->assertDontSee('role=', false);
    }

    public function test_buttons_render_links_buttons_and_disabled_attribute(): void
    {
        $link = $this->blade('<x-ui.button href="#example">Fake link</x-ui.button>');
        $link->assertSee('<a href="#example"', false);

        $button = $this->blade('<x-ui.button>Fake button</x-ui.button>');
        $button->assertSee('<button type="button"', false);

        $disabled = $this->blade('<x-ui.button disabled>Disabled example</x-ui.button>');
        $this->assertMatchesRegularExpression('/<button[^>]*\sdisabled[\s>]/', (string) $disabled);

        $enabled = $this->blade('<x-ui.button>Enabled example</x-ui.button>');
        $this->assertDoesNotMatchRegularExpression('/<button[^>]*\sdisabled[\s>]/', (string) $enabled);
    }

    public function test_table_renders_a_screen_reader_caption(): void
    {
        $view = $this->blade(<<<'BLADE'
            <x-ui.table caption="Fake table caption">
                <x-slot:head><tr><th scope="col">Fake heading</th></tr></x-slot:head>
                <tr><td>Fake cell</td></tr>
            </x-ui.table>
        BLADE);

        $view->assertSee('<caption class="sr-only">Fake table caption</caption>', false);
    }

    public function test_input_label_error_and_password_value_handling(): void
    {
        $labelMatch = $this->blade('<x-form.input name="fake_name" label="Fake name" id="custom-name" />');
        $labelMatch->assertSee('for="custom-name"', false);
        $labelMatch->assertSee('id="custom-name"', false);

        $error = $this->blade('<x-form.input name="fake_email" label="Fake email" :error="\'<script>\'" />');
        $error->assertSee('aria-invalid="true"', false);
        $error->assertSee('aria-describedby="fake_email-error"', false);
        $error->assertSee('&lt;script&gt;', false);
        $error->assertDontSee('<script>', false);

        $escapedLabel = $this->blade('<x-form.input name="fake_label" :label="\'<script>\'" />');
        $escapedLabel->assertSee('&lt;script&gt;', false);
        $escapedLabel->assertDontSee('<script>', false);

        $password = $this->blade('<x-form.input name="fake_password" label="Fake password" type="password" value="not-rendered" />');
        $password->assertDontSee('value=', false);
    }

    public function test_dashboard_route_returns_success_and_displays_dashboard(): void
    {
        $this->get('/')->assertOk()->assertSee('Dashboard');
    }

    public function test_component_gallery_is_not_available_in_testing_environment(): void
    {
        $this->get('/dev/components')->assertNotFound();
    }
}