<!-- resources/js/components/ChatMessages.vue -->
<template>
  <ul class="chat">
    <li class="left clearfix {{ message.role }}" v-for="message in messages" :key="message.id">
      <div class="clearfix">
        <div class="header">
        <strong v-if="message.role === 'user'">
          <!-- Content for user messages -->
          {{ message.user.name }}
        </strong>
        <strong v-else-if="message.role === 'assistant'">
          <!-- Content for assistant messages -->
          <!-- Customize as needed for assistant message -->
          {{ message.prompt.name }}
        </strong>
        </div>
        <p>{{ message.content }}</p>
      </div>
    </li>
  </ul>
</template>

<script>
export default {
   props: ["messages", "threadId"], // Add threadId as a prop
};
</script>
