# ♾️ Loopin Marketing Website

The official website of **Loopin Marketing**, a digital marketing agency in Chennai. Built as a custom WordPress block theme, so the whole site can be run from WordPress with no coding: publish blogs, add videos, edit pages, and read enquiries, with every change live on the website straight away.

## 🚀 Live Website

🔗 [**https://loopinmarketing.com**](https://loopinmarketing.com)

---

## 📸 Screenshots

### 🏠 Home Page

![Home Page](screenshots/home.png)

### 🧩 Services Page

![Services Page](screenshots/services.png)

### 📄 Service Detail Page

![Service Detail Page](screenshots/service-page.png)

### ✉️ Contact Page

![Contact Page](screenshots/contact.png)

### 📱 Mobile View

<img src="screenshots/mobile-home.png" alt="Mobile View" width="320">

---

## ✨ Features

- 🎨 Dark and gold design with global styles editable in the Site Editor
- 🧱 Every section is a block pattern that can be added, moved or removed
- 🎬 "Fresh From Loopin" reels on the Home page: the newest 4 Instagram reels, added in WordPress by pasting the link (the cover picture is added automatically), swipeable on phones
- 🎥 Videos page: client videos in 5 categories (Creative Content, Personal Branding, Models, Product Showcase, AI Videos) that play on the website itself, one at a time
- 🧩 10 service pages: ChatGPT Ads, Video Production, Website Development, Social Media Marketing, Influencer Marketing, Meta Ads, SEO, Google Ads, LinkedIn Marketing, Spotify Ads
- 💰 Price plans on each service page, with one-time and custom pricing cards, a package comparison table and terms
- 🎯 Choosing a plan opens the contact form with the service and plan already filled in and locked
- 📰 Blog with featured post, category filter buttons, 3-column grid and page numbers
- ⏱️ Automatic read time, related posts and reading progress bar on blog posts
- 📑 Table of contents on long blog posts
- ✉️ Built-in contact form that saves every enquiry in WordPress and emails it to hello@loopinmarketing.com
- 🎉 Thank You page after an enquiry is sent, with social links and quick links to the services and home page
- 📋 The form's budget list shows the prices of the service the visitor picks
- 🛡️ Spam protection without puzzles: hidden trap field, time check and rate limit
- 📥 Private "Enquiries" section in wp-admin with an unread count
- 🎁 First-visit offer popup, edited in WordPress
- 💬 Floating WhatsApp button
- ✨ Scroll and hover animations, switched off for "reduce motion" users
- 📌 Sticky header, mobile menu, current page shown in gold
- 🖼️ Uploaded images converted to WebP automatically
- 🔍 SEO with Rank Math: titles, descriptions, sitemap and business schema
- 🔒 Wordfence security, UpdraftPlus backups, theme file editing turned off
- 📱 Fully responsive on phone, tablet and desktop

---

## 📝 Managing the Website

Everything is done in WordPress, no code needed:

| Task | Where in WordPress |
|---|---|
| Write, edit, schedule or delete a blog | Posts |
| Edit page text and images | Pages |
| Add, edit or remove a video on the Videos page | Videos |
| Add an Instagram reel to the Home page (paste the link) | Reels |
| Read contact form enquiries | Enquiries |
| Change the offer popup | Patterns → Offer popup |
| Change colours and fonts | Appearance → Editor → Styles |
| Change the enquiry email address | Settings → General |

---

## 🛠️ Tech Stack

- WordPress (block theme)
- PHP
- HTML
- CSS
- JavaScript
- theme.json
- Rank Math SEO
- LiteSpeed Cache
- Wordfence
- UpdraftPlus
- WP Mail SMTP
- Hostinger hosting
- Git and WP-CLI

---

## 📦 Installation

1. Download or clone this repository into `wp-content/themes/loopin`:

```bash
git clone https://github.com/Loopinmarketing/Loopinmarketing.git loopin
```

2. In WordPress, go to **Appearance → Themes** and activate **Loopin**.
3. Optional: run the setup scripts in `tools/` with WP-CLI to create the service pages, legal pages and SEO settings:

```bash
wp eval-file wp-content/themes/loopin/tools/create-service-pages.php
```

---

## 🚢 Deployment

The live site pulls this repository on the server:

```bash
git pull
wp litespeed-purge all
```

---

## 📁 Project Structure

```text
loopin/
├── assets/
│   ├── css/
│   │   └── theme.css
│   └── js/
│       ├── contact.js
│       ├── motion.js
│       ├── navigation.js
│       ├── offer.js
│       ├── rotator.js
│       ├── video-admin.js
│       └── works.js
├── inc/
│   ├── blog.php
│   ├── contact.php
│   ├── contact-details.php
│   ├── enquiries.php
│   ├── home-faq.php
│   ├── legal-content.php
│   ├── logo.php
│   ├── offer-popup.php
│   ├── performance.php
│   ├── reels.php
│   ├── service-details.php
│   ├── service-page.php
│   ├── services.php
│   ├── videos.php
│   └── whatsapp-button.php
├── parts/
├── patterns/
├── screenshots/
├── templates/
├── tools/
├── functions.php
├── style.css
└── theme.json
```

---

## 📊 How It Works

1. 📝 Write or edit content in WordPress
2. 🎨 The Loopin theme lays it out in the dark and gold design
3. ⚡ LiteSpeed Cache clears itself and the change is live in seconds
4. ✉️ Visitors pick a plan or send enquiries through the contact form or WhatsApp
5. 🎉 They land on a Thank You page with links to keep exploring
6. 📥 Enquiries arrive by email at hello@loopinmarketing.com and are saved in WordPress

---

## 🎯 Project Purpose

The Loopin Marketing website presents the agency's services, shares marketing insights through the blog, and turns visitors into enquiries, while staying simple enough to run without a developer.

---

## 📞 Contact

- 🌐 Website: [loopinmarketing.com](https://loopinmarketing.com)
- 📸 Instagram: [@loopin.marketing](https://www.instagram.com/loopin.marketing/)
- 💼 LinkedIn: [Loopin Marketing](https://www.linkedin.com/company/loopin-marketing/)
- 💬 WhatsApp: [Chat with us](https://wa.me/919361735234)

---

## 👨‍💻 Developer

Designed and developed by **Vijaya Krishnan J**

- GitHub: [https://github.com/VIJAYAKRISHNANJ](https://github.com/VIJAYAKRISHNANJ)

---

© 2026 Loopin Marketing. All rights reserved.
