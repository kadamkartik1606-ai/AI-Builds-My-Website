# Project Decisions — AI Builds My Website

## Product decisions

- Laravel + MySQL store business projects, source documents, reviewed facts and website versions.
- Gemini returns structured website content. Generation uses approved facts and project metadata rather than unreviewed assumptions.
- Website content is stored as JSON so previews and edits work without creating a separate Blade file for every business.
- Manual edits create a new draft version rather than overwriting existing versions.
- Section regeneration has an explicit field whitelist and verifies that non-selected fields remain unchanged after persistence.
- Public sites use unique slugs and are readable only when the related website version is marked `published`.
- Uploaded images are served through a route that confirms the image belongs to the requested project.
- URL import is limited to public HTTP/HTTPS HTML or plain-text pages. Redirects are disabled; local/private/reserved destinations are rejected to reduce SSRF risk.

## Trade-offs and current limits

- Builder authentication and user-level authorization are not implemented. The app is appropriate for local demonstration, not a public multi-tenant deployment.
- No Google Places API or search-engine discovery integration exists. The app stores Google Business links and can attempt to extract a user-supplied public URL.
- JavaScript-rendered, login-protected, anti-bot and redirect-only pages may not extract.
- Photos appear in a basic gallery. AI image understanding, generated alt text and image cropping are not implemented.
- Public URLs are local until the application and storage are deployed.
- Email delivery, analytics, custom domains, unpublish/rollback, background jobs and automated tests for all workflows are not included.

## Next steps

1. Add authentication, authorization policies and tenant isolation before public deployment.
2. Deploy to a PHP/MySQL host and configure durable object storage.
3. Add official Google Business Profile / Places integration if API access is available.
4. Add browser-based extraction for JavaScript-heavy pages with strict URL protections.
5. Expand tests for parsing, URL validation, publication and version integrity.
6. Complete two owner-approved real-business demos and record the required demo video.
