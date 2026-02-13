/**
 * @file
 * JavaScript for the Site Countdown module.
 *
 * Provides real-time countdown updates using Drupal behaviors.
 */

(function (Drupal, drupalSettings) {
  'use strict';

  /**
   * Behavior for countdown timer.
   */
  Drupal.behaviors.siteCountdown = {
    attach: function (context, settings) {
      // Get countdown settings
      const countdownSettings = settings.siteCountdown || {};
      
      if (!countdownSettings.targetDate) {
        return;
      }

      // Find all countdown timers (once per element)
      const timers = context.querySelectorAll('.site-countdown__timer');
      
      timers.forEach((timer) => {
        // Skip if already initialized
        if (timer.dataset.countdownInitialized) {
          return;
        }
        
        timer.dataset.countdownInitialized = 'true';

        // Parse target date
        const targetDate = new Date(countdownSettings.targetDate);
        
        if (isNaN(targetDate.getTime())) {
          console.error('Invalid countdown target date:', countdownSettings.targetDate);
          return;
        }

        // Get countdown elements
        const daysElement = timer.querySelector('[data-countdown-days]');
        const hoursElement = timer.querySelector('[data-countdown-hours]');
        const minutesElement = timer.querySelector('[data-countdown-minutes]');
        const secondsElement = timer.querySelector('[data-countdown-seconds]');

        if (!daysElement || !hoursElement || !minutesElement || !secondsElement) {
          console.error('Missing countdown elements');
          return;
        }

        /**
         * Updates the countdown display.
         */
        function updateCountdown() {
          const now = new Date();
          const difference = targetDate - now;

          // If countdown has expired
          if (difference <= 0) {
            handleExpiry(timer);
            return;
          }

          // Calculate time units
          const days = Math.floor(difference / (1000 * 60 * 60 * 24));
          const hours = Math.floor((difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
          const minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));
          const seconds = Math.floor((difference % (1000 * 60)) / 1000);

          // Update display with animation
          updateValue(daysElement, days);
          updateValue(hoursElement, hours);
          updateValue(minutesElement, minutes);
          updateValue(secondsElement, seconds);
        }

        /**
         * Updates a value with optional animation.
         */
        function updateValue(element, newValue) {
          const oldValue = parseInt(element.textContent, 10);
          const formattedValue = String(newValue).padStart(2, '0');
          
          if (oldValue !== newValue) {
            element.textContent = formattedValue;
            
            // Add pulse animation for value change
            element.parentElement.classList.add('site-countdown__unit--pulse');
            setTimeout(() => {
              element.parentElement.classList.remove('site-countdown__unit--pulse');
            }, 300);
          }
        }

        /**
         * Handles countdown expiry.
         */
        function handleExpiry(timerElement) {
          const countdownContainer = timerElement.closest('.site-countdown');
          
          if (!countdownContainer) {
            return;
          }

          // Stop the interval
          if (timerElement.dataset.countdownInterval) {
            clearInterval(parseInt(timerElement.dataset.countdownInterval, 10));
            delete timerElement.dataset.countdownInterval;
          }

          // Set all values to zero
          daysElement.textContent = '00';
          hoursElement.textContent = '00';
          minutesElement.textContent = '00';
          secondsElement.textContent = '00';

          // Add expired class
          countdownContainer.classList.add('site-countdown--expired');
          countdownContainer.classList.remove('site-countdown--active');

          // Handle hide on expiry
          if (countdownSettings.hideOnExpiry) {
            fadeOut(countdownContainer);
          } else {
            // Show expiry message
            showExpiryMessage(countdownContainer);
          }

          // Dispatch custom event
          const event = new CustomEvent('countdown:expired', {
            detail: {
              targetDate: countdownSettings.targetDate,
              container: countdownContainer
            }
          });
          document.dispatchEvent(event);
        }

        /**
         * Fades out an element and hides it.
         */
        function fadeOut(element) {
          element.style.transition = 'opacity 0.5s ease-out';
          element.style.opacity = '0';
          
          setTimeout(() => {
            element.style.display = 'none';
          }, 500);
        }

        /**
         * Shows expiry message.
         */
        function showExpiryMessage(container) {
          const timer = container.querySelector('.site-countdown__timer');
          const expiryMessage = countdownSettings.expiryMessage || Drupal.t('This countdown has ended.');
          
          if (timer && !container.querySelector('.site-countdown__expired')) {
            const expiredDiv = document.createElement('div');
            expiredDiv.className = 'site-countdown__expired';
            expiredDiv.innerHTML = '<p class="site-countdown__expiry-message">' + escapeHtml(expiryMessage) + '</p>';
            
            timer.style.display = 'none';
            timer.parentNode.insertBefore(expiredDiv, timer.nextSibling);
          }
        }

        /**
         * Escapes HTML to prevent XSS.
         */
        function escapeHtml(text) {
          const div = document.createElement('div');
          div.textContent = text;
          return div.innerHTML;
        }

        // Initialize countdown
        updateCountdown();

        // Update every second
        const intervalId = setInterval(updateCountdown, 1000);
        timer.dataset.countdownInterval = intervalId.toString();

        // Clean up on page unload
        window.addEventListener('beforeunload', () => {
          if (timer.dataset.countdownInterval) {
            clearInterval(parseInt(timer.dataset.countdownInterval, 10));
          }
        });
      });
    },

    detach: function (context, settings, trigger) {
      // Clean up intervals when elements are removed
      if (trigger === 'unload') {
        const timers = context.querySelectorAll('.site-countdown__timer');
        timers.forEach((timer) => {
          if (timer.dataset.countdownInterval) {
            clearInterval(parseInt(timer.dataset.countdownInterval, 10));
            delete timer.dataset.countdownInterval;
            delete timer.dataset.countdownInitialized;
          }
        });
      }
    }
  };

})(Drupal, drupalSettings);
