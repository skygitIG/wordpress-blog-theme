# Papermoss — Free WordPress Blog & Magazine Theme

A **free WordPress block theme** for a **blog** or online **magazine**, built for **full site editing** with **no plugins** needed.
It has a featured post layout, comfortable reading typography, a dark style and ready-made patterns.

![Papermoss, blog home with a large featured post](screenshot.png)

A clean, fast blog theme you can change completely in the WordPress Site Editor.

**[Live demo](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/skygitIG/wordpress-blog-theme/main/blueprint.json)** · **[Download ZIP](https://github.com/skygitIG/wordpress-blog-theme/releases/latest/download/papermoss.zip)**

> The live demo runs a full WordPress in your browser with [WordPress Playground](https://wordpress.org/playground/), so the first load can take two or three minutes. You are logged in, so you can open the Site Editor and try things. Nothing you change is saved.

---

## Features

- **Featured post on the blog home**: your newest sticky post, or simply the newest post
- **9 templates**: blog home, single post, page, page without title, archive, author, search, 404 and a fallback
- **7 block patterns**: featured post hero, post grid, post list, category highlights, newsletter call to action, about the author, page header
- **3 styles**: *Papermoss* (light), *Night moss* (dark) and *Harbour* (blue with brick red)
- **Looks good without images**: posts with no featured image get a coloured block with the category name
- **Made for reading**: 720 px text column, styled quotes, code, tables, lists, captions and comments
- **Two extra block styles**: *Checklist* for lists and *Pull quote* for quotes
- **Accessible**: skip link, visible focus styles, keyboard-friendly menu and search, WCAG AA colours in every style
- **Responsive**, tested from 360 px phones to 1440 px desktops
- **Private and light**: fonts are bundled, there is no tracking, and the theme adds no JavaScript of its own
- **Translation-ready**, GPL licensed, with no "pro" version

Requires **WordPress 6.6+** and **PHP 7.4+**. Tested up to WordPress 7.2.

## More screenshots

| Dark style (Night moss) | Single post | Phone |
|---|---|---|
| <img src="screenshot-dark.png" alt="Blog home in the dark Night moss style" width="380"> | <img src="screenshot-single.png" alt="Single post with category, title, author and featured image" width="380"> | <img src="screenshot-mobile.png" alt="Blog home on a phone" width="170"> |

## Install

### Upload the ZIP (easiest)

1. Download [`papermoss.zip`](https://github.com/skygitIG/wordpress-blog-theme/releases/latest/download/papermoss.zip).
2. In WordPress, go to **Appearance → Themes → Add New → Upload Theme**.
3. Choose the ZIP, click **Install Now**, then **Activate**.

> Use the ZIP from the link above, not GitHub's green **Code** button. That one contains the whole repository, and WordPress cannot install it as a theme.

### With git

```bash
git clone https://github.com/skygitIG/wordpress-blog-theme.git
cp -r wordpress-blog-theme/papermoss /path/to/wordpress/wp-content/themes/
```

Then activate **Papermoss** in **Appearance → Themes**.

## Customise

Everything is in **Appearance → Editor** (the Site Editor). No code needed.

### 1. Featured post

Edit a post, open its settings and turn on **Sticky**. It becomes the large post at the top of the blog home. If several posts are sticky, the newest one is used. If none is, the newest post is shown.

### 2. Dark mode and other styles

Go to **Appearance → Editor → Styles** and choose **Night moss** or **Harbour**, then click **Save**. The style applies to the whole site.

### 3. Colours and fonts

In the same **Styles** panel:

- **Colors → Palette** changes the theme colours. Every block uses them, so one change is enough. Check new text colours with [WebAIM's contrast checker](https://webaim.org/resources/contrastchecker/) and aim for at least 4.5 : 1.
- **Typography** changes fonts and sizes. The theme uses **Newsreader** for headings and **Figtree** for text. WordPress can also install other fonts there.

### 4. Menu, header and footer

- **Menu:** go to **Editor → Navigation**. The header and the footer use the same menu.
- **Logo:** open the header, click next to the site title and add your logo to the *Site Logo* block.
- **Header and footer:** go to **Editor → Patterns**, then **Header** or **Footer** under template parts. Replace the "About this blog" text and set your own links on the social icons.
- **Line above the featured post:** this is your site's tagline. Change it in **Settings → General**.

### 5. Patterns

In a page or template, click **+**, open **Patterns** and choose **Papermoss**. Two tips:

- Use **Page header** together with the **Page without title** template, so the page has only one main heading.
- The **Newsletter** button is a plain link. Point it to the sign-up page of the service you use.

### 6. Posts per page

The blog home shows the featured post plus the number set in **Settings → Reading**. Multiples of three (6, 9 or 12) fill the grid best.

## Demo content

Want your site to look like the demo first?

1. Download [`demo/demo-content.xml`](https://raw.githubusercontent.com/skygitIG/wordpress-blog-theme/main/demo/demo-content.xml) (right-click, *Save link as*).
2. Go to **Tools → Import**, install the **WordPress** importer and run it.
3. Choose the file, tick **Download and import file attachments** and submit.

You get 10 fictional posts in 4 categories, an About page, a Contact page and a menu. Use a test site or a new site, because the posts are added to your existing ones.

## Repository structure

```
├── papermoss/          The theme (this folder is what the ZIP contains)
│   ├── theme.json      Colours, fonts, sizes and spacing
│   ├── style.css       Theme details and a few extra rules
│   ├── functions.php   Featured post, image fallback, block styles
│   ├── templates/      Page layouts
│   ├── parts/          Header, footer, post meta
│   ├── patterns/       Block patterns
│   ├── styles/         Night moss and Harbour
│   └── assets/fonts/   Newsreader and Figtree (WOFF2)
├── demo/               Demo posts and photos
├── blueprint.json      Setup for the live demo
├── CREDITS.md          Photo and font credits
└── LICENSE
```

## Credits

- Design and code: **[CodeWithSky](https://codewithsky.com)**
- Fonts: [Newsreader](https://fonts.google.com/specimen/Newsreader) and [Figtree](https://fonts.google.com/specimen/Figtree) (SIL Open Font License)
- Mara Ellison and all demo posts are fictional

> Free to use for personal and commercial projects. Please keep the small footer credit — it helps CodeWithSky keep making free themes. 🙏

More free templates: **[codewithsky.com/website-templates](https://codewithsky.com/website-templates/)** · Instagram: [@skygitig](https://www.instagram.com/skygitig/)

### Photo credits

The demo photos are from [Unsplash](https://unsplash.com) under the [Unsplash License](https://unsplash.com/license). Every photo and photographer is listed in **[CREDITS.md](CREDITS.md)**. The theme itself contains no photos.

## License

[GPL-2.0-or-later](LICENSE) © 2026 CodeWithSky. Fonts: SIL Open Font License. Demo photos: Unsplash License.
