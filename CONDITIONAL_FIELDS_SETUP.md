# Conditional Fields Setup for Countdown Module

## Overview
The countdown module includes a checkbox field "Hide countdown after expiration" that controls whether expired countdowns continue to display with an expiration message.

## Recommended: Use Conditional Fields Module

To provide a better UX, you can use the [Conditional Fields](https://www.drupal.org/project/conditional_fields) module to only show the "Expiration Message" field when the "Hide countdown after expiration" checkbox is **unchecked**.

### Installation

1. Install the Conditional Fields module:
   ```bash
   composer require drupal/conditional_fields
   drush en conditional_fields
   ```

2. Go to **Structure → Content types → Countdown → Manage form display**

3. Click the **Conditional fields** tab

4. Add a new dependency:
   - **Dependee**: `Hide countdown after expiration` (field_countdown_hide_on_expiry)
   - **Dependent**: `Expiration Message` (field_countdown_expiry_message)

5. Configure the dependency:
   - **Condition**: Value
   - **Trigger values**: Unchecked (or value = 0)
   - **Effect**: Show field when condition is met
   - **State**: Visible

### How it Works

**When "Hide countdown after expiration" is CHECKED (default):**
- The countdown will disappear from the site after its target date passes
- The "Expiration Message" field is hidden (not needed)

**When "Hide countdown after expiration" is UNCHECKED:**
- The countdown will continue to display after its target date passes
- The "Expiration Message" field appears and is used to display a custom message
- Example: "This event has ended. Thank you for participating!"

### Admin Experience

When creating/editing a countdown:
1. Set the target date
2. Decide if you want the countdown to disappear after expiration
3. If keeping it visible (unchecked), provide an expiration message
4. The form intelligently shows/hides the expiration message field based on your choice

### Selection Logic

The countdown block follows this logic:
1. Published countdowns only (status = true)
2. If multiple countdowns exist, sorted by weight then target date
3. Expired countdowns with "Hide countdown after expiration" = checked → HIDDEN
4. Expired countdowns with "Hide countdown after expiration" = unchecked → SHOWN with expiration message
5. The first matching countdown is displayed

### Without Conditional Fields Module

If you choose not to use Conditional Fields, the form will always show both fields. This still works correctly - the expiration message simply won't be used if the countdown is set to hide after expiration.
