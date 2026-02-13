# Changelog

All notable changes to the Site Countdown module will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-02-08

### Added
- Initial release of Site Countdown module
- Config entity for countdown management
- Comprehensive admin UI at `/admin/structure/countdown`
- Full CRUD operations (Create, Read, Update, Delete)
- Countdown block for display in any region
- Real-time JavaScript countdown with automatic updates
- Timezone support for accurate countdowns worldwide
- Mobile-first responsive design
- Accessibility features (WCAG 2.1 AA compliant)
- Support for optional links (internal and external)
- Configurable expiry behavior (hide or show message)
- Smart multiple countdown handling (weight + nearest expiry logic)
- Twig template for easy theming
- Professional default theme with gradient backgrounds
- Dark mode support via CSS media queries
- Reduced motion support for accessibility
- High contrast mode support
- Print-friendly styles
- Configuration management support (drush cex/cim)
- Custom JavaScript event `countdown:expired`
- Comprehensive documentation in README.md
- Two permission levels: administer and view
- Helpful admin interface with status indicators
- Form validation with user-friendly error messages
- Warning for past-dated countdowns
- Cache optimization (60-second max-age)
- Cache tag invalidation on countdown changes
- Timezone-aware cache contexts

### Security
- XSS protection in JavaScript
- Proper permission checks
- Sanitized output in templates
- HTML escaping in dynamic content

### Performance
- Efficient config entity implementation
- Optimized caching strategy
- Lightweight CSS and JavaScript
- No external dependencies
- Minimal DOM manipulation
- Proper interval cleanup on page unload

### Accessibility
- Semantic HTML structure
- ARIA labels where appropriate
- Keyboard navigation support
- Screen reader compatible
- Focus visible indicators
- Color contrast compliance
- Visually hidden utility class
- External link indicators

### Browser Support
- Chrome/Edge (last 2 versions)
- Firefox (last 2 versions)
- Safari (last 2 versions)
- iOS Safari (last 2 versions)
- Android Chrome (last 2 versions)

---

## [Unreleased]

### Planned Features
- Multisite support enhancements
- Additional animation options
- Sound notifications on expiry (optional)
- Integration with Views
- Token support for dynamic content
- Email notifications before expiry
- Recurring countdown support
- Multiple timezone display options
- REST API endpoints
- GraphQL support

---

[1.0.0]: https://github.com/your-repo/site_countdown/releases/tag/1.0.0
