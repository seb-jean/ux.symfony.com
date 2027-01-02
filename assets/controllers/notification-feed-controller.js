import { Controller } from '@hotwired/stimulus';
import { trans } from '../translator.js';

/* stimulusFetch: 'lazy' */
export default class extends Controller {
    static targets = ['list', 'notification'];

    // A new language, without a request
    switch({ target }) {
        this.listTarget.lang = target.value;
        this.notificationTargets.forEach((notification) => this.render(notification));
    }

    // In your app, the message and its parameters come from Mercure
    receive({ params: { message } }) {
        const notification = this.notificationTargets.find(({ dataset }) => dataset.message === message);
        const parameters = JSON.parse(notification.dataset.parameters);
        parameters.count++;
        notification.dataset.parameters = JSON.stringify(parameters);

        this.render(notification);
    }

    render(notification) {
        const { message, parameters } = notification.dataset;

        notification.textContent = trans(message, JSON.parse(parameters), 'messages', this.listTarget.lang);
    }
}
