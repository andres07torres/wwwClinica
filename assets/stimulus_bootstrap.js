import { startStimulusApp } from 'vite-plugin-symfony/stimulus/helpers';
import AuthFormController from './controllers/auth_form_controller.js';
import HelloController from './controllers/hello_controller.js';
import './controllers/csrf_protection_controller.js';

const app = startStimulusApp();
app.register('auth-form', AuthFormController);
app.register('hello', HelloController);
