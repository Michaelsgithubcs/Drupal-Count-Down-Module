# Site Countdown

A professional, themable countdown timer module for Drupal 10/11 that displays responsive countdown timers in your site header.


## Features

- **Easy Admin Interface** - Create and manage countdowns through Drupal's content management system
- **Fully Themable** - 13 customizable settings per block (colors, typography, spacing, borders)
- **Responsive Design** - Mobile-first design that works on all devices
- **Real-time Updates** - JavaScript-powered countdown that updates every second
- **Timezone Support** - Handles timezones correctly for accurate countdowns
- **Flexible Links** - Optional internal or external links
- **Smart Expiry Handling** - Choose to hide or keep displaying countdowns after expiration with custom messages
- **Multiple Countdown Management** - Smart selection when multiple active countdowns exist
- **Content Management** - Uses Drupal's standard content types and fields
- **Role-based Access** - Dedicated "Countdown Admin" role for managing timers
- **Accessibility** - WCAG compliant with screen reader support
- **Performance Optimized** - Efficient caching and lightweight code
- **Reset to Defaults** - Quick button to restore original theme settings


## Installation

1. **Download the module:**
   ```bash
   # Place in your modules/custom directory
   mkdir -p modules/custom
   cd modules/custom
   # Copy the site_countdown folder here
   ```

2. **Enable the module:**
   ```bash
   drush en site_countdown -y
   ```
   
   Or enable via the admin UI at `admin/modules`

4. **Assign Permissions:**
   The module creates a "Countdown Admin" role with appropriate permissions.
   Assign users to this role at `admin/people/roles` or create your own role with the countdown permissions.

5. **Create Admin View (Optional):**
   For better administration, create a View at `admin/structure/views`:
   - View name: "Countdowns"
   - Show: Content of type "Countdown"
   - Add fields: Title, Target Date, Status, Weight
   - Add filters: Published status
   - Add sort: Weight, Target Date
   - This gives countdown admins a dedicated interface to manage timers.

**Important:** If upgrading from a previous version, you may need to:
1. Disable the module
2. Uninstall the module
3. Re-enable the module
This is because the module now uses content types instead of config entities.


## Configuration

### Creating a Countdown

1. Navigate to **Content > Add content** (`/admin/content`)
2. Select **"Countdown"** from the content types
3. Fill in the form:
   - **Title**: Main heading displayed in the countdown
   - **Subtext**: Optional descriptive text (e.g., "Black Friday Sale Coming Soon")
   - **Target Date**: The date and time the countdown is counting down to
   - **Timezone**: Timezone for the countdown
   - **Link URL**: Optional link (internal like `/node/123` or external like `https://example.com`)
   - **Link Text**: Text for the link button
   - **Hide countdown after expiration**: Check to hide the countdown when it expires (default: checked)
     - If **checked**: Countdown disappears after target date passes
     - If **unchecked**: Countdown remains visible with expiration message
   - **Expiry Message**: Custom message to show when countdown expires (only used if "Hide countdown after expiration" is unchecked)
   - **Weight**: Order priority (lower weights display first)
   - **Published**: Enable/disable the countdown

4. Click **"Save"**

**Tip:** For a better UX, install the [Conditional Fields](https://www.drupal.org/project/conditional_fields) module to automatically show/hide the "Expiry Message" field based on the "Hide countdown after expiration" checkbox. See [CONDITIONAL_FIELDS_SETUP.md](CONDITIONAL_FIELDS_SETUP.md) for details.


### Displaying the Countdown

1. Navigate to **Structure > Block layout** (`/admin/structure/block`)
2. Find your header region (or desired region)
3. Click **"Place block"**
4. Search for **"Site Countdown Timer"**
5. Click **"Place block"** and configure if needed
6. Save the block placement

The countdown will now appear in your selected region when active countdowns exist.


## How It Works

### Entity Choice: Content Type

This module uses **Content Types** following Drupal best practices because:

- **CMS Standards**: Drupal is a CMS, so data storage should use content types
- **Field Management**: Leverage Drupal's powerful field system
- **Display Modes**: Use Views and display modes for administration
- **User Roles**: Proper role-based access control
- **Extensibility**: Easy to add new fields or modify behavior
- **Familiarity**: Content editors know how to manage content

### Countdown Selection Logic

When multiple active countdowns exist, the module uses this selection algorithm:

1. **Filter** - Only consider countdown nodes that are:
   - Published (status = 1)
   - Not expired (target date is in the future)

2. **Sort** - Order remaining countdowns by:
   - Weight (ascending - lower numbers first)
   - Target date (nearest expiry first if weights are equal)

3. **Display** - Show the first countdown from the sorted list

**Example:**
```
Countdown A: Weight 0, expires in 5 days  ← DISPLAYED (lowest weight)
Countdown B: Weight 5, expires in 2 days
Countdown C: Weight 10, expires tomorrow
```

### Expiry Handling

When a countdown reaches zero:

1. **JavaScript detects expiry** and stops the timer at 00:00:00:00
2. **If `hide_on_expiry` is TRUE:**
   - The countdown fades out gracefully
   - Block returns empty on page reload
3. **If `hide_on_expiry` is FALSE:**
   - Timer is replaced with expiry message
   - Custom event `countdown:expired` is dispatched

**Custom Event Example:**
```javascript
document.addEventListener('countdown:expired', function(e) {
  console.log('Countdown expired!', e.detail);
  // Your custom code here
});
```


## Theming

### Admin Customization (No Code Required)

The easiest way to customize the countdown appearance is through the admin settings:

1. Navigate to **Configuration > Content > Countdown Settings** (`/admin/config/content/countdown`)
2. Customize the following options:

**Colors:**
- Background Color (hex format, e.g., `#667eea`)
- Text Color (hex format, e.g., `#ffffff`)
- Accent Color (for unit boxes, e.g., `rgba(255, 255, 255, 0.15)`)
- Border Color (e.g., `rgba(255, 255, 255, 0.2)`)

**Typography:**
- Title Font Size (e.g., `1.75rem`, `24px`)
- Number Font Size (e.g., `2rem`, `32px`)
- Font Family (e.g., `'Roboto', sans-serif`, `inherit`)

**Layout:**
- Style: Choose from Banner (full-width), Compact (condensed), or Minimal (ultra-compact)
- Padding (e.g., `1.5rem 1rem`, `2rem`)

3. Click **"Save configuration"**
4. Clear cache to see changes: `drush cr`

**Example Configurations:**

*Dark Theme:*
```
Background: #1a1a2e
Text: #eaeaea
Accent: rgba(233, 69, 96, 0.25)
Border: rgba(233, 69, 96, 0.5)
```

*Light Corporate:*
```
Background: #f8f9fa
Text: #212529
Accent: rgba(0, 123, 255, 0.1)
Border: rgba(0, 123, 255, 0.3)
```

*Festive:*
```
Background: #c41e3a
Text: #ffffff
Accent: rgba(255, 215, 0, 0.2)
Border: rgba(255, 215, 0, 0.5)
```

### Template Override

Copy `templates/countdown.html.twig` to your theme:

```
your_theme/
  templates/
    countdown.html.twig  ← Override here
```

Available variables:
- `{{ title }}` - Countdown title
- `{{ subtext }}` - Countdown subtext
- `{{ is_expired }}` - Boolean, true if expired
- `{{ expiry_message }}` - Message to show when expired
- `{{ has_link }}` - Boolean, true if link exists
- `{{ link_url }}` - URL for the link
- `{{ link_text }}` - Text for the link
- `{{ countdown_id }}` - Machine name
- `{{ attributes }}` - HTML attributes object

### CSS Override (Advanced)

**Method 1 - Override in your theme:**
```css
/* your_theme/css/countdown-override.css */
.site-countdown {
  /* Override specific properties */
  border-radius: 20px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}

.site-countdown__unit {
  /* Custom unit styling */
  background: your-custom-background;
  border-radius: your-custom-radius;
}
```

**Method 2 - Override CSS Custom Properties:**
For advanced theming, override these CSS variables in your theme:
```css
:root {
  --countdown-bg-color: #667eea;
  --countdown-bg-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  --countdown-text-color: #ffffff;
  --countdown-accent-color: rgba(255, 255, 255, 0.15);
  --countdown-border-color: rgba(255, 255, 255, 0.2);
  --countdown-title-size: 1.75rem;
  --countdown-number-size: 2rem;
  --countdown-font-family: inherit;
  --countdown-padding: 1.5rem 1rem;
}
```

**Method 3 - Replace the entire CSS:**
Copy `css/countdown.css` to your theme and modify, then reference it in `your_theme.libraries.yml`:
```yaml
countdown-override:
  css:
    theme:
      css/countdown.css: {}
```

### JavaScript Behavior Override

Extend or modify the behavior in your theme:

```javascript
// your_theme/js/countdown-custom.js
(function (Drupal) {
  'use strict';
  
  // Listen for expiry event
  document.addEventListener('countdown:expired', function(e) {
    // Your custom expiry handling
    console.log('Custom expiry handler');
  });

})(Drupal);
```


## Edge Cases Handled

### 1. No Active Countdowns
- Block returns empty array
- No markup rendered
- No JavaScript loaded

### 2. Multiple Active Countdowns
- Selection algorithm applied (see above)
- Only one countdown displayed at a time
- Clear, documented rule for selection

### 3. Past-Dated Countdowns
- Form shows warning but allows saving
- Countdown appears as expired immediately
- Respects `hide_on_expiry` setting

### 4. Missing Optional Fields
- All optional fields have sensible defaults
- Subtext: Empty string
- Link: Not rendered if empty
- Expiry message: Default text provided
- Timezone: Uses site default

### 5. Invalid Date Formats
- Validation catches errors before save
- Helpful error messages
- Prevents corrupted data

### 6. JavaScript Disabled
- Countdown shows static values (from server render)
- Accessible fallback content
- Progressive enhancement approach

### 7. Timezone Differences
- Server-side expiry check uses configured timezone
- JavaScript uses ISO 8601 date format
- Consistent behavior across timezones


## Permissions

The module provides two permissions:

| Permission | Description | Access |
|------------|-------------|--------|
| `administer countdowns` | Create, edit, delete countdowns | Restricted |
| `view countdown timers` | View countdown timers on site | All users |

Configure at: `/admin/people/permissions#module-site_countdown`


## Configuration Management

Export configuration:
```bash
drush cex -y
```

This exports countdown entities to:
```
config/sync/site_countdown.countdown.COUNTDOWN_ID.yml
```

Import on another environment:
```bash
drush cim -y
```

**Example exported config:**
```yaml
uuid: a1b2c3d4-e5f6-7890-abcd-ef1234567890
langcode: en
status: true
dependencies: {  }
id: black_friday_sale
label: 'Black Friday Sale!'
subtext: 'Amazing deals coming soon'
target_date: '2026-11-27T00:00:00-05:00'
timezone: America/New_York
link_url: '/promotions/black-friday'
link_text: 'View Deals'
expiry_message: 'Sale is now live!'
hide_on_expiry: false
weight: 0
```


## Troubleshooting

### Countdown Not Appearing

1. **Check the countdown is active:**
   - Go to `/admin/structure/countdown`
   - Ensure status checkbox is checked

2. **Check the block is placed:**
   - Go to `/admin/structure/block`
   - Verify "Site Countdown Timer" is in a region

3. **Check it's not expired and hidden:**
   - If expired and `hide_on_expiry` is TRUE, it won't show
   - Create a countdown with a future date to test

4. **Clear cache:**
   ```bash
   drush cr
   ```

### Timer Not Updating

1. **Check JavaScript is enabled** in browser

2. **Check browser console** for errors:
   - Open DevTools (F12)
   - Look for JavaScript errors
   - Check Network tab for failed requests

3. **Verify drupalSettings** are loaded:
   ```javascript
   // In browser console:
   console.log(drupalSettings.siteCountdown);
   ```

### Wrong Time Displayed

1. **Verify timezone setting** in countdown configuration
2. **Check server timezone** matches site configuration
3. **Ensure date format** is correct (HH:MM:SS in 24-hour format)

### Styling Issues

1. **Check CSS is loaded:**
   - View page source
   - Look for `css/countdown.css`

2. **Check for theme conflicts:**
   - Inspect element in DevTools
   - Look for competing CSS rules

3. **Try clearing aggregated CSS:**
   ```bash
   drush cr
   ```


## Performance Considerations

- **Caching**: Block cache max-age set to 60 seconds
- **Cache tags**: Countdown list cache tag for invalidation
- **Cache contexts**: Timezone context for correct display
- **JavaScript**: Efficient interval management with cleanup
- **CSS**: No external dependencies, minimal file size
- **Database**: Config entities are cached and fast to load


## Browser Support

- Chrome/Edge (last 2 versions)
- Firefox (last 2 versions)
- Safari (last 2 versions)
- iOS Safari (last 2 versions)
- Android Chrome (last 2 versions)


## Accessibility

- **WCAG 2.1 AA compliant**
- **Keyboard navigation** supported
- **Screen reader** compatible
- **Focus indicators** clearly visible
- **Color contrast** meets standards
- **Reduced motion** support via media query
- **Semantic HTML** structure


## Development

### Running Code Standards

```bash
# PHP CodeSniffer
phpcs --standard=Drupal,DrupalPractice modules/custom/site_countdown

# Fix automatically
phpcbf --standard=Drupal,DrupalPractice modules/custom/site_countdown
```

### Debugging

Enable debugging in `settings.local.php`:

```php
// Disable caching
$settings['cache']['bins']['render'] = 'cache.backend.null';
$settings['cache']['bins']['page'] = 'cache.backend.null';
$settings['cache']['bins']['dynamic_page_cache'] = 'cache.backend.null';

// Enable Twig debugging
$settings['twig_debug'] = TRUE;
$settings['twig_auto_reload'] = TRUE;
```


## Credits

**Module Author**: Professional Development Team  
**License**: GPL-2.0+  
**Drupal Version**: 10.x, 11.x  
**Maintenance Status**: Actively maintained


## Support

For issues, feature requests, or questions:

1. Check this README first
2. Review the issue queue
3. Create a detailed issue with:
   - Steps to reproduce
   - Expected vs actual behavior
   - Drupal version
   - PHP version
   - Browser (if frontend issue)


## Changelog

### 1.1.0 (2026-02-08)
- **NEW:** Admin customization UI - customize colors, typography, and layout without code
- **NEW:** Settings form at `/admin/config/content/countdown` for easy theming
- **NEW:** Three layout styles: Banner (full-width), Compact, and Minimal
- **NEW:** CSS custom properties for advanced theming flexibility
- Improved default gradient design
- Updated documentation with theming examples
- Refactored CSS to use CSS variables
- Performance improvements in CSS injection


### 1.0.0 (2026-02-08)
- Initial release
- Config entity implementation
- Admin UI with full CRUD operations
- Responsive countdown block
- Real-time JavaScript updates
- Timezone support
- Expiry handling
- Multiple countdown selection logic
- Full theming support
- Accessibility compliance
- Configuration management support

---

**Enjoy your countdown timers!**
