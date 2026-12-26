import { startStimulusApp } from 'vite-plugin-symfony/stimulus/helpers';
import AuthFormController from './controllers/auth_form_controller.js';
import ClockController from './controllers/clock_controller.js';
import DropdownHoverController from './controllers/dropdown_hover_controller.js';
import HelloController from './controllers/hello_controller.js';
import SidebarController from './controllers/sidebar_controller.js';
import TopbarSearchController from './controllers/topbar_search_controller.js';
import './controllers/csrf_protection_controller.js';

const app = startStimulusApp();
app.register('auth-form', AuthFormController);
app.register('clock', ClockController);
app.register('dropdown-hover', DropdownHoverController);
app.register('hello', HelloController);
app.register('sidebar', SidebarController);
app.register('topbar-search', TopbarSearchController);
