# Letterhead Generator

A simple PHP letterhead generator for creating printable A4 company letterheads from reusable HTML templates. The app lets you fill in company details, preview different designs, generate a printable page, and save editable HTML source copies for later manual adjustments.

## Requirements

- XAMPP, WAMP, Laragon, or any local PHP server
- PHP 8.0 or newer recommended
- A browser

## Running Locally

Place this project in your web server document root. For XAMPP on Windows, the expected path is:

```text
C:\xampp\htdocs\letterhead
```

Start Apache, then open:

```text
http://localhost/letterhead/
```

## How To Use

1. Open `index.php` in the browser.
2. Enter the company details such as name, email, phone, address, website, and services.
3. Select a letterhead template from the template list.
4. Use the live preview to check the design.
5. Click **Generate Letterhead** to open the printable version.
6. Use **Print / Save PDF** to print or export the letterhead.
7. Use **Edit Source** to open the saved editable HTML copy.

## Source Snapshots

Every render in `show.php` creates a unique HTML copy in the `sources` folder. Filenames use the current date and time, for example:

```text
sources/2026-05-14-16-31-10.html
```

These saved source files are self-contained for editing. The template CSS is embedded directly in the `<head>` inside a `<style>` tag instead of being loaded through a stylesheet link.

This makes each saved source file easier to manually edit without needing to switch between the HTML file and `templates/template-styles.css`.

## Project Structure

```text
letterhead/
|-- index.php                 # Main form and live preview screen
|-- show.php                  # Renders letterheads and saves source snapshots
|-- lib/
|   `-- template-engine.php   # Template catalog, input cleaning, and rendering helpers
|-- templates/
|   |-- *.html                # Letterhead template markup
|   `-- template-styles.css   # Shared template styling
|-- samples/                  # Template preview images
`-- sources/                  # Generated editable HTML snapshots
```

## Editing Templates

Template files live in `templates`. They use placeholders such as:

```html
{{company_name}}
{{company_upper}}
{{email}}
{{phone}}
{{address}}
{{services}}
```

Conditional sections can be wrapped like this:

```html
{{#email}}
<span>{{email}}</span>
{{/email}}
```

If the value is empty, the wrapped section is removed from the rendered output.

## Adding A New Template

1. Add a new template HTML file to `templates`.
2. Add any needed CSS to `templates/template-styles.css`.
3. Add a preview image to `samples`.
4. Register the template in `lh_catalog()` inside `lib/template-engine.php`.

Each catalog entry needs an `id`, `name`, preview `sample`, template `file`, and a short `note`.

## Notes

- Generated source files can accumulate quickly during previewing and testing.
- It is safe to delete old files from `sources` when they are no longer needed.
- Do not delete files in `templates` or `samples` unless you are also updating the template catalog.
