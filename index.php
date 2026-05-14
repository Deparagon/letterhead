<?php

declare(strict_types=1);

require __DIR__ . '/lib/template-engine.php';

$catalog = lh_catalog();
$data = lh_sample_data();
$selected = $catalog[0]['id'];

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Letterhead Generator</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #17202c;
            --muted: #667085;
            --line: #d9e0ea;
            --panel: #ffffff;
            --soft: #f4f7fb;
            --accent: #1267b1;
            --accent-dark: #0a3d69;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--soft);
            color: var(--ink);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .app-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(360px, 520px) minmax(420px, 1fr);
            gap: 18px;
            padding: 18px;
        }

        .panel {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 8px;
            min-width: 0;
        }

        .form-panel {
            padding: 18px;
            overflow: auto;
            max-height: calc(100vh - 36px);
        }

        .preview-panel {
            padding: 18px;
            display: flex;
            flex-direction: column;
            min-height: calc(100vh - 36px);
        }

        h1 {
            margin: 0 0 14px;
            font-size: 22px;
            line-height: 1.2;
        }

        h2 {
            margin: 22px 0 12px;
            font-size: 15px;
            line-height: 1.3;
        }

        .field-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 12px;
            font-weight: 700;
            color: #354052;
        }

        input,
        textarea {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            padding: 10px 11px;
            font: inherit;
            font-size: 14px;
            color: var(--ink);
            background: #fff;
        }

        textarea {
            min-height: 74px;
            resize: vertical;
        }

        input:focus,
        textarea:focus {
            outline: 2px solid rgba(18, 103, 177, .18);
            border-color: var(--accent);
        }

        .template-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .template-option {
            position: relative;
        }

        .template-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .template-card {
            display: grid;
            grid-template-columns: 66px 1fr;
            gap: 10px;
            min-height: 86px;
            padding: 9px;
            border: 1px solid #d9e0ea;
            border-radius: 8px;
            cursor: pointer;
            background: #fff;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .template-card img {
            width: 66px;
            height: 68px;
            object-fit: cover;
            border: 1px solid #e5eaf1;
            background: #f8fafc;
        }

        .template-title {
            display: block;
            font-size: 13px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 4px;
        }

        .template-note {
            display: block;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.3;
        }

        .template-option input:checked + .template-card {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(18, 103, 177, .12);
        }

        .actions {
            margin: 18px 0 0;
            padding: 14px 0 0;
            background: #fff;
            border-top: 1px solid var(--line);
            display: flex;
            justify-content: flex-end;
        }

        .button {
            border: 0;
            border-radius: 7px;
            background: var(--accent);
            color: #fff;
            padding: 11px 16px;
            font: inherit;
            font-weight: 800;
            cursor: pointer;
        }

        .button:hover {
            background: var(--accent-dark);
        }

        .preview-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 14px;
        }

        .preview-head h2 {
            margin: 0;
            font-size: 18px;
        }

        .preview-shell {
            flex: 1;
            min-height: 0;
            overflow: auto;
            background: #d6dde7;
            border: 1px solid #c9d2df;
            border-radius: 8px;
            padding: 18px;
        }

        .preview-frame-wrap {
            position: relative;
            overflow: hidden;
            width: calc(210mm * .42);
            height: calc(297mm * .42);
            margin: 0 auto;
        }

        iframe {
            position: absolute;
            inset: 0 auto auto 0;
            display: block;
            width: 210mm;
            height: 297mm;
            border: 0;
            background: #fff;
            transform: scale(.42);
            transform-origin: top left;
            box-shadow: 0 12px 26px rgba(16, 24, 40, .22);
        }

        @media (max-width: 980px) {
            .app-shell {
                grid-template-columns: 1fr;
            }

            .form-panel,
            .preview-panel {
                max-height: none;
            }
        }

        @media (max-width: 640px) {
            .app-shell {
                padding: 10px;
            }

            .field-grid,
            .template-grid {
                grid-template-columns: 1fr;
            }

            .preview-frame-wrap {
                width: calc(210mm * .32);
                height: calc(297mm * .32);
            }

            iframe {
                transform: scale(.32);
            }
        }
    </style>
</head>
<body>
    <main class="app-shell">
        <section class="panel form-panel">
            <h1>Letterhead Generator</h1>

            <form id="letterheadForm" method="post" action="show.php">
                <div class="field-grid">
                    <?php foreach (lh_fields() as $key => $label): ?>
                        <?php $isLong = in_array($key, ['address', 'services'], true); ?>
                        <div class="field <?php echo $isLong ? 'full' : ''; ?>">
                            <label for="<?php echo lh_e($key); ?>"><?php echo lh_e($label); ?></label>
                            <?php if ($isLong): ?>
                                <textarea id="<?php echo lh_e($key); ?>" name="<?php echo lh_e($key); ?>"><?php echo lh_e($data[$key] ?? ''); ?></textarea>
                            <?php else: ?>
                                <input id="<?php echo lh_e($key); ?>" name="<?php echo lh_e($key); ?>" value="<?php echo lh_e($data[$key] ?? ''); ?>">
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <h2>Templates</h2>
                <div class="template-grid">
                    <?php foreach ($catalog as $template): ?>
                        <label class="template-option">
                            <input
                                type="radio"
                                name="template"
                                value="<?php echo lh_e($template['id']); ?>"
                                <?php echo $template['id'] === $selected ? 'checked' : ''; ?>
                            >
                            <span class="template-card">
                                <img src="<?php echo lh_e($template['sample']); ?>" alt="<?php echo lh_e($template['name']); ?>">
                                <span>
                                    <span class="template-title"><?php echo lh_e($template['name']); ?></span>
                                    <span class="template-note"><?php echo lh_e($template['note']); ?></span>
                                </span>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>

                <div class="actions">
                    <button class="button" type="submit">Generate Letterhead</button>
                </div>
            </form>
        </section>

        <section class="panel preview-panel">
            <div class="preview-head">
                <h2>Preview</h2>
            </div>
            <div class="preview-shell">
                <div class="preview-frame-wrap">
                    <iframe id="previewFrame" title="Letterhead preview" scrolling="no"></iframe>
                </div>
            </div>
        </section>
    </main>

    <script>
        const form = document.getElementById('letterheadForm');
        const frame = document.getElementById('previewFrame');
        let previewTimer = null;

        function updatePreview() {
            const params = new URLSearchParams(new FormData(form));
            params.set('preview', '1');
            frame.src = `show.php?${params.toString()}`;
        }

        form.addEventListener('input', () => {
            window.clearTimeout(previewTimer);
            previewTimer = window.setTimeout(updatePreview, 180);
        });

        form.addEventListener('change', updatePreview);
        updatePreview();
    </script>
</body>
</html>
