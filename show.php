<?php

declare(strict_types=1);

require __DIR__ . '/lib/template-engine.php';

$source = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;
$data = lh_clean_input($source);
$template = lh_selected_template($source);
$data['template_name'] = $template['name'];
$isPreview = isset($source['preview']) && (string) $source['preview'] === '1';
$rendered = lh_render_template($template, $data);

function lh_source_snapshot_target(string $directory): ?array
{
    if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
        return null;
    }

    $base = date('Y-m-d-H-i-s');
    for ($i = 0; $i < 100; $i++) {
        $suffix = $i === 0 ? '' : '-' . ($i + 1);
        $fileName = $base . $suffix . '.html';
        $path = $directory . DIRECTORY_SEPARATOR . $fileName;
        $handle = @fopen($path, 'xb');

        if ($handle !== false) {
            fclose($handle);
            return [$fileName, $path];
        }
    }

    $fileName = $base . '-' . bin2hex(random_bytes(3)) . '.html';
    $path = $directory . DIRECTORY_SEPARATOR . $fileName;
    $handle = @fopen($path, 'xb');

    if ($handle === false) {
        return null;
    }

    fclose($handle);
    return [$fileName, $path];
}

function lh_prepare_source_snapshot(string $html, string $fileName, string $cssPath): string
{
    $css = is_file($cssPath) ? (string) file_get_contents($cssPath) : '';
    $styleTag = "<style>\n" . trim($css) . "\n    </style>";

    $html = preg_replace(
        '/\s*<link\s+rel="stylesheet"\s+href="templates\/template-styles\.css\?v=[^"]*"\s*>\s*/',
        "\n    " . $styleTag . "\n",
        $html,
        1
    ) ?? $html;

    return str_replace('href="sources/' . $fileName . '"', 'href="' . $fileName . '"', $html);
}

$sourceSnapshot = lh_source_snapshot_target(__DIR__ . DIRECTORY_SEPARATOR . 'sources');
$sourceFileName = $sourceSnapshot[0] ?? '';

ob_start();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo lh_e($data['company_name'] ?: 'Letterhead'); ?></title>
    <link rel="stylesheet" href="templates/template-styles.css?v=<?php echo (int) filemtime(__DIR__ . '/templates/template-styles.css'); ?>">
    <style>
        @page {
            size: A4;
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            min-height: 100%;
            font-family: "Segoe UI", Arial, sans-serif;
            background: <?php echo $isPreview ? '#ffffff' : '#eef2f7'; ?>;
        }

        .screen-toolbar {
            position: sticky;
            top: 0;
            z-index: 20;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 12px 18px;
            background: #111827;
            color: #fff;
            box-shadow: 0 8px 24px rgba(17, 24, 39, .18);
        }

        .screen-toolbar strong {
            font-size: 15px;
        }

        .toolbar-actions {
            display: flex;
            gap: 10px;
        }

        .toolbar-actions a,
        .toolbar-actions button {
            border: 1px solid rgba(255, 255, 255, .24);
            border-radius: 7px;
            background: #fff;
            color: #111827;
            padding: 9px 12px;
            font: inherit;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
        }

        .sheet-wrap {
            <?php if (!$isPreview): ?>
            padding: 24px;
            <?php endif; ?>
        }

        .sheet {
            width: 210mm;
            height: 297mm;
            margin: <?php echo $isPreview ? '0' : '0 auto'; ?>;
            background: #fff;
            box-shadow: <?php echo $isPreview ? 'none' : '0 18px 42px rgba(16, 24, 40, .22)'; ?>;
        }

        @media print {
            html,
            body {
                width: 210mm;
                height: 297mm;
                background: #fff;
            }

            .screen-toolbar {
                display: none;
            }

            .sheet-wrap {
                padding: 0;
            }

            .sheet {
                margin: 0;
                box-shadow: none;
                width: 210mm;
                height: 297mm;
            }
        }
    </style>
</head>
<body>
    <?php if (!$isPreview): ?>
        <div class="screen-toolbar">
            <strong><?php echo lh_e($template['name']); ?> Letterhead</strong>
            <div class="toolbar-actions">
                <a href="index.php">Edit</a>
                <?php if ($sourceFileName !== ''): ?>
                    <a href="sources/<?php echo lh_e($sourceFileName); ?>">Edit Source</a>
                <?php endif; ?>
                <button type="button" onclick="window.print()">Print / Save PDF</button>
            </div>
        </div>
    <?php endif; ?>

    <div class="sheet-wrap">
        <div class="sheet">
            <?php echo $rendered; ?>
        </div>
    </div>
</body>
</html>
<?php

$page = (string) ob_get_clean();

if ($sourceSnapshot !== null) {
    $snapshotHtml = lh_prepare_source_snapshot($page, $sourceFileName, __DIR__ . '/templates/template-styles.css');
    @file_put_contents($sourceSnapshot[1], $snapshotHtml, LOCK_EX);
}

echo $page;
