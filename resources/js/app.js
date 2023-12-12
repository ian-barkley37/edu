/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

import './bootstrap';
import { createApp } from 'vue';

/**
 * Next, we will create a fresh Vue application instance. You may then begin
 * registering components with the application instance so they are ready
 * to use in your application's views. An example is included for you.
 */

import ChatMessages from './components/ChatMessages.vue';
import ChatForm from './components/ChatForm.vue';

const app = createApp({
    data() {
        return {
            messages: [],
            threadId: '' // Define threadId here
        };
    },
    methods: {
        fetchMessages() {
            axios.get(`/messages/${this.threadId}`).then(response => {
                this.messages = response.data;
            });
        },
        addMessage(message) {
            //this.messages.push(message);
            axios.post(`/messages/${this.threadId}`, message).then(response => {
                console.log(response.data);
            });
        }
    },
    created() {

    },
    mounted() {
        this.threadId = document.getElementById('app').dataset.threadId;

        this.fetchMessages();

        window.Echo.private('chat')
            .listen('MessageSent', (e) => {
                console.log('MessageSent');
                console.log(e.message.content);

                console.log(this.messages[0]);
                this.messages = [...this.messages,
                   e.message
                ];
            });

    },
});




app.component('chat-messages', ChatMessages);
app.component('chat-form', ChatForm);



//import ExampleComponent from './components/ExampleComponent.vue';
//app.component('example-component', ExampleComponent);


/**
 * The following block of code may be used to automatically register your
 * Vue components. It will recursively scan this directory for the Vue
 * components and automatically register them with their "basename".
 *
 * Eg. ./components/ExampleComponent.vue -> <example-component></example-component>
 */

//Object.entries(import.meta.glob('./**/*.vue', { eager: true })).forEach(([path, definition]) => {
//     app.component(path.split('/').pop().replace(/\.\w+$/, ''), definition.default);
// });

/**
 * Finally, we will attach the application instance to a HTML element with
 * an "id" attribute of "app". This element is included with the "auth"
 * scaffolding. Otherwise, you will need to add an element yourself.
 */

app.mount('#app');
