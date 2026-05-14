<?php

declare(strict_types=1);

function lh_fields(): array
{
    return [
        'company_name' => 'Company Name',
        'tagline' => 'Tagline',
        'email' => 'Email',
        'phone' => 'Phone',
        'phone_alt' => 'Phone 2',
        'mobile' => 'Mobile',
        'address' => 'Address',
        'website' => 'Website',
        'social_link' => 'Social Link',
        'registration' => 'Registration / RC No.',
        'services' => 'Services / Business Line',
    ];
}

function lh_sample_data(): array
{
    return [
        'company_name' => 'Femmight Royal Enterprise',
        'tagline' => 'Integrity, Excellence and Service',
        'email' => 'info@company.com',
        'phone' => '0800 000 0000',
        'phone_alt' => '',
        'mobile' => '0700 000 0000',
        'address' => 'No. 165 Station Road, Osogbo, Osun State, Nigeria',
        'website' => 'www.company.com',
        'social_link' => '@companyhandle',
        'registration' => 'RC 000000',
        'services' => 'General Contracts, Trading and Consultancy',
    ];
}

function lh_catalog(): array
{
    return [
        [
            'id' => 'ruby-wave',
            'name' => 'Ruby Wave',
            'sample' => 'samples/5.png',
            'source' => 'samples/5.png',
            'file' => 'ruby-wave.html',
            'note' => 'Curved red and black footer accent',
        ],
        [
            'id' => 'ruby-footer-band',
            'name' => 'Ruby Footer Band',
            'sample' => 'samples/10.png',
            'source' => 'samples/10.png',
            'file' => 'ruby-footer-band.html',
            'note' => 'Strong top and bottom contact bars',
        ],
        [
            'id' => 'cyan-corporate',
            'name' => 'Cyan Corporate',
            'sample' => 'samples/12.png',
            'source' => 'samples/12.png',
            'file' => 'cyan-corporate.html',
            'note' => 'Clean corporate header with footer icons',
        ],
        [
            'id' => 'gold-bottom',
            'name' => 'Gold Bottom',
            'sample' => 'samples/13.png',
            'source' => 'samples/13.png',
            'file' => 'gold-bottom.html',
            'note' => 'Warm gold footer strip',
        ],
        [
            'id' => 'black-gold-split',
            'name' => 'Black Gold Split',
            'sample' => 'samples/15.png',
            'source' => 'samples/15.png',
            'file' => 'black-gold-split.html',
            'note' => 'Bold black header with gold angles',
        ],
        [
            'id' => 'blue-ribbon',
            'name' => 'Blue Ribbon',
            'sample' => 'samples/16.png',
            'source' => 'samples/16.png',
            'file' => 'blue-ribbon.html',
            'note' => 'Soft blue ribbon arcs',
        ],
        [
            'id' => 'coral-corner',
            'name' => 'Coral Corner',
            'sample' => 'samples/168.png',
            'source' => 'samples/168.png',
            'file' => 'coral-corner.html',
            'note' => 'Opposing dark and coral curves',
        ],
        [
            'id' => 'navy-gold-top',
            'name' => 'Navy Gold Top',
            'sample' => 'samples/17.png',
            'source' => 'samples/17.png',
            'file' => 'navy-gold-top.html',
            'note' => 'Navy frame with gold tab',
        ],
        [
            'id' => 'green-wave',
            'name' => 'Green Wave',
            'sample' => 'samples/18.png',
            'source' => 'samples/18.png',
            'file' => 'green-wave.html',
            'note' => 'Fresh green sidebar and flowing footer',
        ],
        [
            'id' => 'minimal-red',
            'name' => 'Minimal Red',
            'sample' => 'samples/2.png',
            'source' => 'samples/2.png',
            'file' => 'minimal-red.html',
            'note' => 'Simple red and charcoal frame',
        ],
        [
            'id' => 'blue-grid',
            'name' => 'Blue Grid',
            'sample' => 'samples/32.png',
            'source' => 'samples/32.png',
            'file' => 'blue-grid.html',
            'note' => 'Blue and gold geometric footer',
        ],
        [
            'id' => 'cyan-footer',
            'name' => 'Cyan Footer',
            'sample' => 'samples/4.png',
            'source' => 'samples/4.png',
            'file' => 'cyan-footer.html',
            'note' => 'Blue stripe header and contact footer',
        ],
        [
            'id' => 'yellow-industrial',
            'name' => 'Yellow Industrial',
            'sample' => 'samples/43.png',
            'source' => 'samples/43.png',
            'file' => 'yellow-industrial.html',
            'note' => 'High contrast black and yellow style',
        ],
        [
            'id' => 'red-blue-corners',
            'name' => 'Red Blue Corners',
            'sample' => 'samples/45.png',
            'source' => 'samples/45.png',
            'file' => 'red-blue-corners.html',
            'note' => 'Diagonal corner accents',
        ],
        [
            'id' => 'purple-bands',
            'name' => 'Purple Bands',
            'sample' => 'samples/6.png',
            'source' => 'samples/6.png',
            'file' => 'purple-bands.html',
            'note' => 'Purple footer and angled frame',
        ],
        [
            'id' => 'teal-modern',
            'name' => 'Teal Modern',
            'sample' => 'samples/7.png',
            'source' => 'samples/7.png',
            'file' => 'teal-modern.html',
            'note' => 'Clean cyan modern business style',
        ],
        [
            'id' => 'magenta-side',
            'name' => 'Magenta Side',
            'sample' => 'samples/8.png',
            'source' => 'samples/8.png',
            'file' => 'magenta-side.html',
            'note' => 'Side color rail and compact header',
        ],
        [
            'id' => 'forest-frame',
            'name' => 'Forest Frame',
            'sample' => 'samples/Screenshot 2026-05-12 222857.png',
            'source' => 'samples/Screenshot 2026-05-12 222857.png',
            'file' => 'forest-frame.html',
            'note' => 'Rounded forest header and footer',
        ],
    ];
}

function lh_catalog_by_id(): array
{
    $byId = [];
    foreach (lh_catalog() as $template) {
        $byId[$template['id']] = $template;
    }
    return $byId;
}

function lh_clean_input(array $source): array
{
    $data = [];
    foreach (lh_fields() as $key => $label) {
        $value = isset($source[$key]) ? (string) $source[$key] : '';
        $value = trim(str_replace(["\r\n", "\r"], "\n", $value));
        $data[$key] = $value;
    }
    return $data;
}

function lh_selected_template(array $source): array
{
    $catalog = lh_catalog_by_id();
    $id = isset($source['template']) ? preg_replace('/[^a-z0-9-]/', '', (string) $source['template']) : '';
    if ($id === '' || !isset($catalog[$id])) {
        return lh_catalog()[0];
    }
    return $catalog[$id];
}

function lh_e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function lh_template_path(array $template): string
{
    return dirname(__DIR__) . DIRECTORY_SEPARATOR . 'templates' . DIRECTORY_SEPARATOR . $template['file'];
}

function lh_render_template(array $template, array $data): string
{
    $path = lh_template_path($template);
    if (!is_file($path)) {
        return '<div class="letter-page missing-template"><p>Template file not found.</p></div>';
    }

    $html = (string) file_get_contents($path);
    $data = array_merge(lh_sample_data(), $data);

    $html = preg_replace_callback('/\{\{#([a-z0-9_]+)\}\}(.*?)\{\{\/\1\}\}/s', static function (array $matches) use ($data): string {
        $key = $matches[1];
        return trim((string) ($data[$key] ?? '')) !== '' ? $matches[2] : '';
    }, $html);

    $computed = lh_computed_values($data);
    $values = array_merge($data, $computed);

    foreach ($values as $key => $value) {
        $html = str_replace('{{' . $key . '}}', nl2br(lh_e((string) $value)), $html);
    }

    return preg_replace('/\{\{[a-z0-9_]+\}\}/', '', $html) ?? $html;
}

function lh_computed_values(array $data): array
{
    $company = trim((string) ($data['company_name'] ?? 'Company Name'));
    $words = preg_split('/\s+/', $company) ?: [];
    $initials = '';
    foreach ($words as $word) {
        if ($word !== '') {
            $initials .= strtoupper(substr($word, 0, 1));
        }
        if (strlen($initials) >= 2) {
            break;
        }
    }

    $contactParts = [];
    foreach (['phone', 'mobile', 'email', 'website'] as $key) {
        if (!empty($data[$key])) {
            $contactParts[] = $data[$key];
        }
    }

    return [
        'company_initials' => $initials !== '' ? $initials : 'LH',
        'company_upper' => strtoupper($company),
        'contact_summary' => implode(' | ', $contactParts),
        'template_name' => $data['template_name'] ?? '',
        'today' => date('F j, Y'),
    ];
}

