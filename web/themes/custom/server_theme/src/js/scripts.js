(function ($, Drupal, once) {
  'use strict';

  /**
   * Reveal on scroll functionality.
   */
  Drupal.behaviors.revealOnScroll = {
    attach: function (context, settings) {
      once('revealOnScroll', '.reveal-on-scroll', context).forEach((el) => {
        const reveal = () => {
          const windowHeight = window.innerHeight;
          const elementTop = el.getBoundingClientRect().top;
          const elementVisible = 150;

          if (elementTop < windowHeight - elementVisible) {
            el.classList.add('visible');
          }
        };
        window.addEventListener('scroll', reveal);
        reveal(); // Run once on load
      });
    }
  };

  /**
   * Smooth scrolling for anchor links.
   */
  Drupal.behaviors.smoothScroll = {
    attach: function (context, settings) {
      $(once('smoothScroll', 'a[href^="#"]', context)).on('click', function (e) {
        e.preventDefault();
        const target = this.getAttribute('href');
        if (target && $(target).length) {
          $('html, body').animate({
            scrollTop: $(target).offset().top
          }, 800);
        }
      });
    }
  };

  /**
   * Back to top button functionality.
   */
  Drupal.behaviors.backToTop = {
    attach: function (context, settings) {
      const backToTopBtn = once('backToTop', '.back-to-top', context);
      if (backToTopBtn.length) {
        const $btn = $(backToTopBtn);

        $(window).on('scroll.backToTop', function () {
          if ($(window).scrollTop() > 300) {
            $btn.addClass('show');
          } else {
            $btn.removeClass('show');
          }
        });

        $btn.on('click', function (e) {
          e.preventDefault();
          $('html, body').animate({ scrollTop: 0 }, 800);
        });
      }
    }
  };

  /**
   * Mobile menu toggle functionality.
   */
  Drupal.behaviors.mobileMenuToggle = {
    attach: function (context, settings) {
      const button = once('menu-toggle', '#menu-toggle', context).pop();
      const menu = once('mobile-menu', '#mobile-menu', context).pop();

      if (button && menu) {
        button.addEventListener('click', () => {
          menu.classList.toggle('hidden'); // Show/hide
          menu.classList.toggle('flex');   // Switch layout
        });
      }
    }
  };

  /**
   * Subscription modal functionality.
   */
  Drupal.behaviors.subscriptionModal = {
    attach: function (context, settings) {
      const modal = once('subscription-modal', '#subscriptionModal', context).shift();

      if (modal) {
        // Show popup on load
        modal.classList.remove('hidden');

        // Close buttons
        const closeBtn = modal.querySelector('#closeModal');
        const cancelBtn = modal.querySelector('#cancelSubscribe');

        [closeBtn, cancelBtn].forEach(btn => {
          if (btn) {
            btn.addEventListener('click', () => modal.classList.add('hidden'));
          }
        });

        // Optional: close when clicking outside modal
        modal.addEventListener('click', (e) => {
          if (e.target === modal) {
            modal.classList.add('hidden');
          }
        });
      }
    }
  };

})(jQuery, Drupal, once);
