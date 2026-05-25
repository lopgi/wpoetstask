# Answers to technical questions

### 1. How long did you spend on the coding test? What would you add to your solution if you had more time?

Roughly half a day end-to-end - a bit of time scoping the data model and design, then the PHP/MySQL CRUD, and the last stretch on the front-end interactions (tab → slider → 1:1 image sync, and the mobile accordion + background-image slider variant).

A few things I would add given more time:

- **Auth on the admin.** Right now `/admin` is open. I'd add a simple login (sessions, hashed passwords with `password_hash`) and a `users` table. For a production setup I'd put it behind HTTPS and add CSRF on every form (I already have the helper, just not extended across every flow).
- **Image handling.** Server-side resizing/cropping to a guaranteed 1:1 for column 3, plus WebP conversion and a small/large variant so the mobile background isn't loading the same 800x800 as desktop. Right now I'm relying on the user uploading a sensible square (or using a URL).
- **Drag-to-reorder.** The `sort_order` column is there but it's a number field today. jQuery UI sortable on the admin list would be a much nicer experience.
- **A real JSON API.** I render data server-side because the spec said "fetch the data to display the section". Splitting reads into `api/categories.php` and `api/slides.php?cat=X` would let the front-end lazy-load slides per tab instead of shipping them all on first paint - worth doing once you have more than a handful of categories.
- **Tests.** A couple of PHPUnit tests around the upload/validation helpers, and a Cypress (or Playwright) smoke that clicks through the tabs and confirms the column-3 image changes.
- **Caching headers + a small build step.** Versioned `style.css?v=...`, gzip via Apache, and lazy-load the slider plugin only when the section is in viewport.
- **Accessibility polish.** The tab list uses Bootstrap nav-pills but I'd give it proper ARIA roles (`role="tab"`, `aria-selected`) and keyboard nav (arrow keys to move between tabs).

### 2. How would you track down a performance issue in production? Have you ever had to do this?

Yes - on a Laravel + MySQL site I'd worked on, the listing page started taking 6-8 seconds at peak. The path I usually take:

1. **Confirm where the time is going.** First question is always *server, network, or browser*. Open DevTools → Network and look at the TTFB on the document vs. the size of subsequent assets. If TTFB is bad, it's a back-end problem; if the document is fast but the page feels slow, it's render/JS.
2. **Reproduce with a profiler.** On PHP I reach for Xdebug profiling or Blackfire / Tideways depending on what's available. On the Laravel project it was Telescope + slow query log - that surfaced an N+1 from an Eloquent relation being lazy-loaded inside a loop.
3. **Check the DB.** `SHOW PROCESSLIST`, slow query log, then `EXPLAIN` on the offenders. Nine times out of ten it's a missing index or a query that's joining/filtering on a non-indexed column. The fix on that Laravel issue was a composite index plus eager-loading the relation - dropped the page from ~7s to ~400ms.
4. **Look at the server itself.** `htop`, IO wait, PHP-FPM pool saturation, memory pressure. A page can be "slow" because the box is swapping, not because the code is bad.
5. **Front-end side.** Lighthouse / WebPageTest, look at LCP and CLS, check for render-blocking JS and unoptimised images. Often a quick win is moving a third-party script to `defer` or lazy-loading below-the-fold images.
6. **Add monitoring so you don't have to fly blind next time.** New Relic / Datadog APM if budget allows, otherwise something lightweight like a server-timing header plus structured logs you can grep. The "tracking it down" exercise is much faster the second time when you already have traces.

The general principle I try to stick to: **measure before you optimise.** It's easy to assume the slow thing is X and rewrite it, only to find the real cost was somewhere else entirely.

### 3. Please describe yourself using JSON.

```json
{
    "name": "Monalisa",
    "role": "Full-stack developer",
    "based_in": "India",
    "stack": {
        "comfortable_with": ["PHP", "MySQL", "JavaScript", "jQuery", "HTML5", "CSS3", "Bootstrap", "WordPress"],
        "learning": ["React", "Node.js", "TypeScript"],
        "tools": ["Git", "VS Code", "XAMPP", "phpMyAdmin", "Postman"]
    },
    "what_i_enjoy": [
        "Turning a Figma file into something that feels right on every device",
        "Cleaning up a query plan and watching the page load instantly",
        "Building admin interfaces non-technical users can actually use"
    ],
    "working_style": {
        "communication": "ask early, ship in small pieces, demo often",
        "code": "readable over clever, prepared statements always, comments where the why isn't obvious",
        "debugging": "reproduce, isolate, then fix"
    },
    "values": ["honesty about estimates", "ownership of bugs", "leaving the codebase a bit better than I found it"],
    "outside_of_work": ["reading", "tea", "long walks"],
    "looking_for": "a team that ships, gives feedback, and lets me grow into more responsibility"
}
```
