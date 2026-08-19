import './bootstrap';

import { tns } from 'tiny-slider';

import './shared/dark-mode.js';
import '../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js';

import '../assets/vendor/glightbox/js/glightbox';
import '../assets/vendor/choices/js/choices.min';
import '../assets/vendor/purecounterjs/dist/purecounter_vanilla';

import '../assets/vendor/plyr/plyr';

import './shared/toast';
import './shared/showToast';
import './shared/csrf-token.js';
import './front/main.js';

import './functions.js';
/*import '../assets/vendor/aos/aos';*/

import Alpine from 'alpinejs';
window.Alpine = Alpine;

Alpine.start();
