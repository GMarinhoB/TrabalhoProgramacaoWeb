# Copilot Instructions for AI Agents

## Project Overview
This is a static website project for "Mercedes AMG" with the following structure:
- `html/index.html`: Main HTML file, written in Brazilian Portuguese, with sections for navigation, video, map, testimonials, visit scheduling, and a photo gallery.
- `css/style.css`: Central stylesheet, defines color palette, layout, and component styles. Uses background images from the `img/` folder.
- `img/`: Contains images used for branding and backgrounds.

## Key Patterns & Conventions
- **HTML Structure**: Uses semantic tags (`header`, `nav`, `section`, `aside`, `article`) and IDs for layout regions (`#container`, `#logo`, `#principal`, `#conteudo`, etc.).
- **Styling**: All styles are in `css/style.css`. Color palette is defined in a comment at the top. Images are referenced with relative paths (e.g., `../img/MercedesLogo.png`).
- **Navigation**: Navigation bar is a simple `<ul>` list styled with CSS. All links are placeholders except for the logo.
- **Media Embeds**: Video and map are embedded via `<iframe>` in dedicated `<article>` sections.
- **Forms**: The "Visitas" section uses a simple form with custom-styled inputs. Note: There is a typo in `input calss="campo"` (should be `class`).
- **No JavaScript**: The project is currently static with no JavaScript or build tools.

## Developer Workflows
- **No build step**: Edit HTML/CSS directly. Open `html/index.html` in a browser to preview changes.
- **Image management**: Place new images in `img/` and reference them with relative paths in HTML or CSS.
- **Adding content**: Add new sections or update navigation by editing `index.html` and updating styles in `style.css` as needed.

## Project-Specific Notes
- **Language**: All user-facing text is in Brazilian Portuguese.
- **Responsiveness**: No explicit responsive design; layout uses fixed widths (e.g., `#container` is 1400px wide).
- **Accessibility**: No ARIA roles or accessibility features are present.
- **Known Issues**: Typo in `input calss="campo"` in the visit form; consider fixing to ensure correct styling.

## Examples
- To add a new navigation item, edit the `<nav><ul>` in `index.html` and add a corresponding style in `style.css` if needed.
- To change the background image, update the `background` property in `#container` in `style.css`.

## Key Files
- `html/index.html`: Main content and structure
- `css/style.css`: All styles and layout
- `img/`: Static images

---
For more details, see the code comments in each file. Keep all new content and comments in Brazilian Portuguese to match the existing project.
