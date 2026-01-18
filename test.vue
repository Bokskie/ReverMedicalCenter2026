<template>
  <form @submit.prevent="sendReview">
    <input v-model="name" placeholder="Name" required />
    <input v-model="email" placeholder="Email" type="email" required />
    <textarea v-model="message" placeholder="Message"></textarea>
    <button type="submit">Send</button>
  </form>
</template>

<script>
export default {
  data() {
    return {
      name: "",
      email: "",
      message: "",
    };
  },
  methods: {
    async sendReview() {
      try {
        const res = await fetch("http://localhost/ReverMedicalCenter/backend/php_mailer/send_email.php", {

          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({
            name: this.name,
            email: this.email,
            message: this.message,
          }),
        });
        const data = await res.json();
        console.log("Response:", data);
        alert(data.status === "success" ? "Email sent!" : "Failed to send.");
      } catch (err) {
        console.error("Error:", err);
      }
    },
  },
};
</script>
