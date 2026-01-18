<template>
    <div>
        <section class="rmci-contact-page-container">
            <div class="rmci-contact-header-container">
                <h1 class="rmci-contact-header">Get In Touch</h1>
                <p class="rmci-contact-paragraph">We're here to help. Whether you have a question about our services or need assistance, please don't hesitate to reach out.</p>
            </div>

            <!-- NEW: Contact Grid Section -->
            <div class="rmci-contact-grid-container">
                <div 
                    class="rmci-contact-grid-card rmci-animated-content" 
                    v-for="(card, index) in contactCards" 
                    :key="card.title"
                    :style="{ 'animation-delay': (index * 0.15) + 's' }">
                    <div class="rmci-contact-grid-icon">
                        <i :class="card.icon"></i>
                    </div>
                    <h3>{{ card.title }}</h3>
                    <p>{{ card.text }}</p>
                    <a v-if="card.link" :href="card.link" class="rmci-contact-link">{{ card.linkText }}</a>
                </div>
            </div>

            <!-- Social Media Section -->
            <div class="rmci-social-media-section rmci-animated-content" style="animation-delay: 0.5s;">
                <h3>Connect With Us</h3>
                <div class="rmci-social-icons">
                    <a href="https://www.facebook.com/ReverMedicalCenterInc2022/" target="_blank" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="https://www.facebook.com/messages/t/266271940574418" target="_blank" aria-label="Messenger"><i class="fa-brands fa-facebook-messenger"></i></a>
                </div>
            </div>
        </section>

        <!-- "How Can We Help?" Section -->
        <section class="rmci-help-section rmci-animated-content" style="animation-delay: 0.4s;">
            <div class="rmci-help-container">
                <h2 class="rmci-section-header">How Can We Help?</h2>
                <div class="rmci-help-grid">
                    <div class="rmci-help-card" v-for="link in quickLinks" :key="link.title">
                        <i :class="link.icon"></i>
                        <h3>{{ link.title }}</h3>
                        <p>{{ link.text }}</p>
                        <router-link v-if="link.link" :to="link.link" class="rmci-button rmci-help-btn">{{ link.buttonText }}</router-link>
                        <a v-if="link.href" :href="link.href" class="rmci-button rmci-help-btn">{{ link.buttonText }}</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="rmci-faq-section rmci-animated-content" style="animation-delay: 0.6s;">
            <div class="rmci-faq-container">
                <h2 class="rmci-section-header">Frequently Asked Questions</h2>
                <div class="rmci-faq-accordion">
                    <div v-for="(faq, index) in faqItems" :key="index" class="rmci-faq-item" :class="{ active: activeFaqIndex === index }">
                        <button class="rmci-faq-question" @click="toggleFaq(index)">
                            <span>{{ faq.question }}</span>
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <div class="rmci-faq-answer">
                            <p>{{ faq.answer }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

         <!-- Map Section -->
        <section class="rmci-map-section rmci-animated-content" style="animation-delay: 0.8s;">
            <div class="rmci-map-header">
                <h2 class="rmci-section-header">Find Us Here</h2>
                <a href="https://www.google.com/maps/dir//Rever+Medical+Center+Inc.,+Zone+4,+Capunuyan,+Aplaya,+Jasaan,+Misamis+Oriental/data=!4m6!4m5!1m1!4e2!1m2!1m1!1s0x32e01e3a0d159f3b:0x809485434523a525?sa=X" target="_blank" class="rmci-button rmci-directions-btn">
                    <i class="fa-solid fa-diamond-turn-right"></i> Get Directions
                </a>
            </div>
            <div class="rmci-map-container">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3944.536929988114!2d124.7579178152495!3d8.64198189739589!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x32e01e3a0d159f3b%3A0x809485434523a525!2sRever%20Medical%20Center%20Inc.!5e0!3m2!1sen!2sph!4v1630000000000" 
                    width="600" 
                    height="450" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy"
                    title="Location of Rever Medical Center Inc. on Google Maps">
                </iframe>
            </div>
        </section>
     </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';

// --- Contact Cards Data ---
const contactCards = ref([
    { 
        icon: "fa-solid fa-location-dot", 
        title: "Our Address", 
        text: "Zone 4, Capunuyan, Aplaya, Jasaan, Misamis Oriental, 9003",
        link: null
    },
    { 
        icon: "fa-solid fa-phone", 
        title: "Phone Number", 
        text: "For inquiries and appointments, call us at:", 
        link: "tel:0888904412",
        linkText: "(088) 890 4412"
    },
    { 
        icon: "fa-solid fa-envelope", 
        title: "Email Address", 
        text: "Send us your questions via email:", 
        link: "mailto:revermedicalcenter.hr1@gmail.com",
        linkText: "revermedicalcenter.hr1@gmail.com"
    }
]);

// --- Quick Links Data ---
const quickLinks = ref([
    { 
        title: "Find a Doctor", 
        text: "Browse our directory to find the right specialist for your needs.", 
        icon: "fa-solid fa-user-doctor", 
        link: "/doctors",
        buttonText: "View Doctors"
    },
    { 
        title: "Explore Services", 
        text: "Learn more about our comprehensive medical services and facilities.", 
        icon: "fa-solid fa-stethoscope", 
        link: "/services",
        buttonText: "See Services"
    },
    { 
        title: "Emergency Care", 
        text: "Our Emergency Room is open 24/7 for urgent medical needs. Call (088) 890 4412.", 
        icon: "fa-solid fa-truck-medical", 
        href: "tel:0888904412",
        buttonText: "Call Now"
    },
]);

// --- FAQ State ---
const activeFaqIndex = ref(null);
const faqItems = ref([
    {
        question: "Do you accept HMO cards?",
        answer: "Yes, we are accredited by major Health Maintenance Organizations (HMOs). For a complete list of our partners, please visit our information desk or call our billing section."
    },
    {
        question: "How can I get a copy of my medical records?",
        answer: "To request a copy of your medical records, please visit our Medical Records office from Monday to Saturday, 8:30 AM to 5:50 PM. A valid ID is required for processing the request."
    },
    {
        question: "Is parking available?",
        answer: "Yes, we offer free parking for our patients and visitors. The parking area is located at the front of the hospital building."
    },
    {
        question: "Is the laboratory open 24/7?",
        answer: "Yes, our laboratory is open 24 hours a day, 7 days a week to accommodate your needs at any time."
    },
    {
        question: "Do you offer drug testing or pre-employment packages?",
        answer: "Yes, we provide drug testing services and comprehensive pre-employment medical packages. Please approach our laboratory staff for more details."
    },
    {
        question: "Is ultrasound available every day?",
        answer: "Yes, ultrasound services are available. However, it is strictly by appointment. Please contact us to schedule your procedure."
    },
    {
        question: "How much is a Chest X-Ray?",
        answer: "The price for a Chest X-Ray depends on the specific request from your doctor. For a standard PA view, the price is ₱330.00."
    },
    {
        question: "How long do I need to fast for a Whole Abdomen Ultrasound?",
        answer: "For a Whole Abdomen Ultrasound, you are required to fast for at least 6 hours before the procedure to ensure the best imaging results."
    },
    {
        question: "What should I do in case of a medical emergency?",
        answer: "Please proceed immediately to our Emergency Room, open 24/7. For ambulance assistance or urgent inquiries, call our hotline at (088) 890 4412. Our team is ready to handle critical and life-threatening conditions at any time."
    },
    {
        question: "Do I need an appointment for the Emergency Room?",
        answer: "No, the ER does not require an appointment. Patients are attended to based on the severity of their condition (triage system), ensuring that critical cases receive immediate attention."
    },
    {
        question: "What do I need to bring to the Emergency Room?",
        answer: "If possible, please bring a valid ID, your HMO card or PhilHealth ID, and a list of current medications. However, in critical situations, immediate medical care is our priority regardless of documentation."
    }
]);

function toggleFaq(index) {
    if (activeFaqIndex.value === index) {
        activeFaqIndex.value = null; // Close if already open
    } else {
        activeFaqIndex.value = index; // Open the new one
    }
}

// --- Scroll Animation ---
onMounted(() => {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1
    });

    document.querySelectorAll('.rmci-animated-content').forEach(el => {
        observer.observe(el);
    });
});
</script>

<style scoped>
/* --- Page Layout & Header --- */
.rmci-contact-page-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 60px 20px;
    text-align: center;
}

.rmci-contact-header {
    font-size: var(--wp-represent-font-size-x-large);
    font-weight: 700;
    color: var(--text-color-black);
    margin-bottom: 15px;
    position: relative;
    display: inline-block;
}

.rmci-contact-header::after {
    content: '';
    position: absolute;
    left: 50%;
    bottom: -10px;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background-color: var(--primary-color);
    border-radius: 2px;
}

.rmci-contact-paragraph {
    font-size: var(--wp-represent-font-size-normal);
    color: var(--text-color-gray);
    max-width: 700px;
    margin: 60px auto 0 auto;
    line-height: 1.8;
}

/* --- NEW: Contact Grid Section --- */
.rmci-contact-grid-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    margin: 60px auto 0 auto;
}

.rmci-contact-grid-card {
    background-color: #fff;
    padding: 35px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.07);
    border: 1px solid #eee;
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.rmci-contact-grid-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(52, 189, 223, 0.15);
}

.rmci-contact-grid-icon {
    font-size: 42px;
    color: var(--primary-color);
    margin-bottom: 20px;
    display: inline-block;
    background-color: #eef7fa;
    width: 80px;
    height: 80px;
    line-height: 80px;
    border-radius: 50%;
}

.rmci-contact-grid-card h3 {
    font-size: 22px;
    font-weight: 600;
    color: var(--text-color-black);
    margin-bottom: 10px;
}

.rmci-contact-grid-card p {
    color: var(--text-color-gray);
    line-height: 1.7;
    margin-bottom: 15px;
}

.rmci-contact-link {
    font-size: 18px;
    font-weight: 500;
    color: var(--primary-color);
    text-decoration: none;
    transition: color 0.3s ease;
}

.rmci-contact-link:hover {
    color: var(--button-background);
    text-decoration: underline;
}


/* --- Social Media Section --- */
.rmci-social-media-section {
    margin-top: 60px;
    padding-top: 40px;
    border-top: 1px solid #eee;
}

.rmci-social-media-section h3 {
    font-size: 20px;
    font-weight: 600;
    color: var(--text-color-black);
    margin-bottom: 20px;
}

.rmci-social-icons {
    display: flex;
    justify-content: center;
    gap: 20px;
}

.rmci-social-icons a {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background-color: #f0f0f0;
    color: var(--text-color-gray);
    font-size: 18px;
    transition: all 0.3s ease;
}

.rmci-social-icons a:hover {
    background-color: var(--primary-color);
    color: #fff;
    transform: translateY(-3px);
}

/* --- "How Can We Help?" Section --- */
.rmci-help-section {
    padding: 80px 20px;
    background-color: #f7f9fc;
}

.rmci-help-container {
    max-width: 1200px;
    margin: 0 auto;
}

.rmci-help-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
}

.rmci-help-card {
    background-color: #fff;
    padding: 35px;
    border-radius: 15px;
    text-align: center;
    border: 1px solid #e9eef2;
    transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    display: flex;
    flex-direction: column;
}

.rmci-help-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(52, 189, 223, 0.1);
    border-color: var(--primary-color);
}

.rmci-help-card i {
    font-size: 42px;
    color: var(--primary-color);
    margin-bottom: 20px;
}
.rmci-help-card h3 { font-size: 22px; font-weight: 600; margin-bottom: 15px; color: var(--text-color-black); }
.rmci-help-card p { font-size: 16px; color: var(--text-color-gray); line-height: 1.7; flex-grow: 1; margin-bottom: 25px; }
.rmci-help-btn {
    margin-top: auto; /* Push button to the bottom */
}


/* --- FAQ Section --- */
.rmci-faq-section {
    padding: 80px 20px 0 20px;
}

.rmci-faq-container {
    max-width: 800px;
    margin: 0 auto;
}

.rmci-section-header {
    text-align: center;
    margin-bottom: 40px;
    font-size: var(--wp-represent-font-size-x-large);
    font-weight: 700;
    color: var(--text-color-black);
}

.rmci-faq-accordion {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.rmci-faq-item {
    background-color: #fff;
    border: 1px solid #eee;
    border-radius: 10px;
    overflow: hidden;
    transition: all 0.3s ease-in-out;
}

.rmci-faq-item.active {
    border-color: var(--primary-color);
    box-shadow: 0 8px 20px rgba(52, 189, 223, 0.1);
}

.rmci-faq-question {
    width: 100%;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    text-align: left;
    background: none;
    border: none;
    cursor: pointer;
    font-size: 18px;
    font-weight: 600;
    color: var(--text-color-black);
}

.rmci-faq-question i {
    transition: transform 0.3s ease;
    color: var(--text-color-gray);
}

.rmci-faq-item.active .rmci-faq-question i {
    transform: rotate(180deg);
    color: var(--primary-color);
}

.rmci-faq-answer {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s ease-in-out, padding 0.4s ease-in-out;
}

.rmci-faq-answer p {
    padding: 0 20px 20px 20px;
    margin: 0;
    color: var(--text-color-gray);
    line-height: 1.8;
}

.rmci-faq-item.active .rmci-faq-answer {
    max-height: 200px; /* Adjust as needed */
}

/* --- Map Section --- */
.rmci-map-section {
    padding: 80px 20px;
    text-align: center;
}

.rmci-map-header {
    margin-bottom: 40px;
}

.rmci-directions-btn {
    padding: 12px 30px;
    font-size: 18px;
}

.rmci-directions-btn i {
    margin-right: 10px;
}

.rmci-map-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    height: 450px;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.rmci-map-container iframe {
    width: 100%;
    height: 100%;
    border: none;
}

/* --- Responsive Styles --- */
@media (max-width: 768px) {
    .rmci-contact-info-card {
        flex-direction: column;
        padding: 30px;
    }
    .rmci-map-container {
        height: 300px;
    }
}

/* --- Animation Styles --- */
.rmci-animated-content {
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.8s ease-out, transform 0.8s ease-out;
}

.rmci-animated-content.is-visible {
    opacity: 1;
    transform: translateY(0);
}

.visually-hidden { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0; }
</style>
