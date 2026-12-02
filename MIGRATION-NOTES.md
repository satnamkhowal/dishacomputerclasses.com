# Repository migration

`je2` is the canonical application repository.

The legacy `jaipur-engieneers` repository contains a large set of older SEO/content folders and should not be copied wholesale into `je2`, because that would overwrite the current application structure and create conflicting routes.

Migration policy:

- Keep the current `je2` application and routes intact.
- Selectively migrate only verified, non-duplicate content from `jaipur-engieneers`.
- Preserve the legacy repository until selective migration has been verified.
