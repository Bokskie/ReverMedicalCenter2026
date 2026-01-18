<template>
  <div class="rmci-chat-widget-container">
    <div class="rmci-chat-window" :class="{ active: chatWindowActive }" ref="chatWindowRef">
      <div class="rmci-chat-header">
        <p>RMCI Virtual Assistant</p>
        <div class="rmci-chat-header-buttons">
          <button @click="clearChat" class="rmci-chat-header-btn" title="Clear Chat">
            <i class="fa-solid fa-eraser"></i>
          </button>
          <button @click="closeChat" class="rmci-chat-header-btn" title="Close Chat">
            <i class="fa-solid fa-times"></i>
          </button>
        </div>
      </div>
      
      <div class="rmci-chat-body" ref="chatBodyRef">
        <div v-for="(msg, index) in messages" :key="msg.id || index">
            <div v-if="msg.typing" class="rmci-typing-indicator">
                <span></span><span></span><span></span>
            </div>
            <div v-else class="rmci-message-row" :class="msg.sender">
                <div v-if="msg.sender === 'bot'" class="rmci-bot-avatar-container">
                    <img src="@/assets/image/rmci-logo.png" alt="Bot" class="rmci-bot-avatar">
                </div>
                <div class="rmci-message-wrapper">
                    <div class="rmci-chat-message" :class="msg.sender">
                        <div class="rmci-message-content" v-html="msg.content"></div>
                    </div>
                    <div class="rmci-message-meta">
                        <span class="rmci-timestamp">{{ msg.timestamp }}</span>
                        <div v-if="msg.sender === 'bot' && msg.content && !msg.hasQuickReplies" class="rmci-feedback-buttons">
                            <button class="rmci-feedback-btn feedback-up" :class="{ selected: msg.feedbackGiven === 'up' }" title="Helpful" @click="handleFeedback(msg.id, 'up')" :disabled="msg.feedbackGiven"><i class="fa-solid fa-thumbs-up"></i></button>
                            <button class="rmci-feedback-btn feedback-down" :class="{ selected: msg.feedbackGiven === 'down' }" title="Not Helpful" @click="handleFeedback(msg.id, 'down')" :disabled="msg.feedbackGiven"><i class="fa-solid fa-thumbs-down"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </div>

      <div class="rmci-chat-input-area">
        <input 
          type="text" 
          v-model="chatInputText" 
          :placeholder="isBotTyping ? 'Assistant is typing...' : 'Type a message...'" 
          :disabled="isBotTyping"
          @keypress.enter="sendMessage"
          ref="chatInputRef"
        >
        <button @click="sendMessage" :disabled="isBotTyping">
          <i class="fa-solid fa-paper-plane"></i>
        </button>
      </div>
    </div>

    <div v-show="!chatWindowActive" @click="openChat" class="rmci-chat-bubble">
      <i class="fa-solid fa-comments"></i>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, nextTick } from 'vue';
import { useRouter } from 'vue-router';

const router = useRouter();
const chatWindowActive = ref(false);
const messages = ref([]);
const chatInputText = ref("");
const isBotTyping = ref(false);
const chatUserName = ref(sessionStorage.getItem('chatUserName') || null);
const chatBodyRef = ref(null);
const chatInputRef = ref(null);

const STORAGE_KEY_HISTORY = 'chatHistory';
const STORAGE_KEY_USERNAME = 'chatUserName';

const scrollToBottom = () => {
    nextTick(() => {
        if (chatBodyRef.value) {
            chatBodyRef.value.scrollTop = chatBodyRef.value.scrollHeight;
        }
    });
};

const saveHistory = () => {
    sessionStorage.setItem(STORAGE_KEY_HISTORY, JSON.stringify(messages.value));
    if (chatUserName.value) {
        sessionStorage.setItem(STORAGE_KEY_USERNAME, chatUserName.value);
    }
};

const loadHistory = () => {
    const history = sessionStorage.getItem(STORAGE_KEY_HISTORY);
    if (history) {
        messages.value = JSON.parse(history);
    }
    chatUserName.value = sessionStorage.getItem(STORAGE_KEY_USERNAME) || null;
    scrollToBottom();
};

// --- DITO YUNG MGA BUTTONS (Quick Replies) ---
const generateQuickReplies = () => {
    return `
    <div class='rmci-quick-replies'>
        <button class='rmci-quick-reply-btn' data-reply='What services do you offer?'>🏥 Services</button>
        <button class='rmci-quick-reply-btn' data-reply='Do you accept HMO?'>💳 HMO & Insurance</button>
        <button class='rmci-quick-reply-btn' data-reply='How to book an appointment?'>📅 Book Appointment</button>
        <button class='rmci-quick-reply-btn' data-reply='Check doctor schedules'>👨‍⚕️ Doctor Schedules</button>
        <button class='rmci-quick-reply-btn' data-reply='Facilities'>🏨 Facilities</button>
        <button class='rmci-quick-reply-btn' data-reply='Operating Hours'>🕒 Operating Hours</button>
        <button class='rmci-quick-reply-btn' data-reply='Location'>📍 Location</button>
        <button class='rmci-quick-reply-btn' data-reply='Contact Info'>📞 Contact Us</button>
        <button class='rmci-quick-reply-btn' data-reply='About RMCI'>ℹ️ About Us</button>
    </div>`;
};

const backToMenuHTML = `
    <div class='rmci-quick-replies'>
        <button class='rmci-quick-reply-btn' data-reply='Main Menu'>⬅️ Back to Main Menu</button>
    </div>`;

const openChat = () => {
    chatWindowActive.value = true;
    if (messages.value.length === 0) {
        if (chatUserName.value) {
            const welcomeBack = `Hi ${chatUserName.value}! How can I help you today? Here are some common questions:`;
            const buttons = generateQuickReplies();
            addMessage('bot', welcomeBack, false, true, (msgId) => {
                const msgIndex = messages.value.findIndex(m => m.id === msgId);
                if (msgIndex !== -1) {
                    messages.value[msgIndex].content += buttons;
                    saveHistory();
                    scrollToBottom();
                }
            });
        } else {
            addMessage('bot', "Hello! I'm the RMCI virtual assistant. What's your name?", true);
        }
    }
    scrollToBottom();
    nextTick(() => chatInputRef.value?.focus());
};

const closeChat = () => {
    chatWindowActive.value = false;
};

const clearChat = () => {
    messages.value = [];
    chatUserName.value = null;
    sessionStorage.removeItem(STORAGE_KEY_HISTORY);
    sessionStorage.removeItem(STORAGE_KEY_USERNAME);
    setTimeout(() => {
        addMessage('bot', "Hello! I'm the RMCI virtual assistant. What's your name?", true);
    }, 300);
};

const addMessage = (sender, content, typing = false, hasQuickReplies = false, callback = null) => {
    const id = Date.now();
    const date = new Date();
    const timestamp = date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    
    if (sender === 'user') {
        messages.value.push({ id, sender, content, timestamp, typing: false });
        saveHistory();
        scrollToBottom();
        return;
    }

    // Bot message
    isBotTyping.value = true;

    if (!typing) {
        const msgObj = { id, sender: 'bot', content, timestamp, typing: false, hasQuickReplies };
        messages.value.push(msgObj);
        isBotTyping.value = false;
        saveHistory();
        scrollToBottom();
        if (callback) callback(id);
        return;
    }

    const msgObj = { id, sender: 'bot', content: '', timestamp, typing: true, hasQuickReplies };
    messages.value.push(msgObj);
    scrollToBottom();

    // Simulate typing delay
    setTimeout(() => {
        const msgIndex = messages.value.findIndex(m => m.id === id);
        if (msgIndex === -1) return;

        messages.value[msgIndex].typing = false;
        
        // Typewriter effect
        let i = 0;
        const speed = 15; // ms per char
        const typeWriter = () => {
            if (i < content.length) {
                messages.value[msgIndex].content += content.charAt(i);
                i++;
                scrollToBottom();
                setTimeout(typeWriter, speed);
            } else {
                isBotTyping.value = false;
                saveHistory();
                nextTick(() => chatInputRef.value?.focus());
                if (callback) callback(id);
            }
        };
        typeWriter();
    }, 1000);
};

const sendMessage = (text = null, silent = false) => {
    if (isBotTyping.value) return;
    
    const input = typeof text === 'string' && text ? text : chatInputText.value.trim();
    if (input === "") return;

    if (!silent) {
        addMessage('user', input);
    }
    chatInputText.value = "";

    // Name handling
    if (!chatUserName.value && input) {
        // Simple name extraction
        let name = input.split(' ')[0].replace(/[^\p{L}]/gu, '');
        chatUserName.value = name.charAt(0).toUpperCase() + name.slice(1);
        
        const welcomeMsg = `Nice to meet you, ${chatUserName.value}! How can I help you? Here are some common questions:`;
        const quickReplies = generateQuickReplies();
        
        setTimeout(() => {
            addMessage('bot', welcomeMsg, true, true, (msgId) => {
                // Append quick replies after typing finishes
                const msgIndex = messages.value.findIndex(m => m.id === msgId);
                if (msgIndex !== -1) {
                    messages.value[msgIndex].content += quickReplies;
                    saveHistory();
                    scrollToBottom();
                }
            });
        }, 500);
        return;
    }

    // Process response
    setTimeout(() => {
        const response = findResponse(input);
        const content = response.text;
        const buttons = response.buttons || '';

        addMessage('bot', content, response.typing, response.hasQuickReplies, (msgId) => {
            if (buttons) {
                const msgIndex = messages.value.findIndex(m => m.id === msgId);
                if (msgIndex !== -1) {
                    messages.value[msgIndex].content += buttons;
                    saveHistory();
                    scrollToBottom();
                }
            }
        });
    }, silent ? 0 : 500);
};

const handleQuickReplyClick = (e) => {
    const btn = e.target;
    if (btn.classList.contains('rmci-quick-reply-btn')) {
        if (btn.disabled) return;
        const reply = btn.getAttribute('data-reply');
        const isSilent = reply === 'Main Menu';
        sendMessage(reply, isSilent);
    }
};

const handleLinkClick = (e) => {
    const link = e.target.closest('a');
    if (link && link.closest('.rmci-chat-message.bot')) {
        e.preventDefault();
        const href = link.getAttribute('href');
        if (href) {
            router.push(href);
            closeChat();
        }
    }
};

const handleFeedback = (msgId, type) => {
    const msgIndex = messages.value.findIndex(m => m.id === msgId);
    if (msgIndex !== -1 && !messages.value[msgIndex].feedbackGiven) {
        messages.value[msgIndex].feedbackGiven = type;
        saveHistory();
    }
};

onMounted(() => {
    loadHistory();
    if (chatBodyRef.value) {
        chatBodyRef.value.addEventListener('click', handleQuickReplyClick);
        chatBodyRef.value.addEventListener('click', handleLinkClick);
    }
});

onUnmounted(() => {
    if (chatBodyRef.value) {
        chatBodyRef.value.removeEventListener('click', handleQuickReplyClick);
        chatBodyRef.value.removeEventListener('click', handleLinkClick);
    }
});

// --- Response Logic ---
const responsesMap = new Map([
    [['main menu', 'menu', 'back', 'options', 'start over'], { text: "Here are the available options:", buttons: generateQuickReplies(), typing: false }],
    [['hello', 'hi'], { text: "Hi there! How can I assist you today?", buttons: backToMenuHTML }],
    [['hours', 'open', 'operating hours', 'office hours'], { text: `Hello! Thank you for contacting Rever Medical Center Inc.<br><br>
Our office is open Monday to Friday, from 8:00 AM to 5:00 PM.<br>
You’ve reached us outside our office hours, but don’t worry — we’ll get back to you as soon as we’re open.<br>
For emergencies, please get in touch with 09666522068.<br><br>
Thank you and stay safe!<br>
— Rever Medical Center Inc.`, buttons: backToMenuHTML }],
    [['location', 'address', 'what is your location?'], { text: "We are located at Zone 4, Capunuyan, Aplaya, Jasaan, Misamis Oriental. You can find an interactive map on our <a href='/contact'>Contact Us</a> page.", buttons: backToMenuHTML }],
    [['contact', 'phone', 'number', 'contact info'], { text: "You can reach us at +63 88 8904412. For other inquiries, you can email us at revermedicalcenter.hr1@gmail.com.", buttons: backToMenuHTML }],
    [['appointment', 'doctor', 'schedule', 'how to book an appointment?', 'check doctor schedules', 'book an appointment now!', 'contact clinic'], { text: "For appointments and schedules, please visit our <a href='/doctors'>Find a Doctor</a> page and check the contact number of the doctor's secretary.", buttons: backToMenuHTML }],
    [['services', 'what services do you offer?', 'service'], { text: "Navigating you to our services page now...", action: () => { router.push('/services'); setTimeout(() => { closeChat(); }, 500); } }],
    [['about', 'about rmci'], { text: "You can learn more about our history, mission, and vision on the <a href='/about'>About Us</a> page.", buttons: backToMenuHTML }],
    [['facilities', 'facility', 'rooms', 'equipment'], { text: "Check out our state-of-the-art facilities on the <a href='/facilities'>Facilities</a> page.", buttons: backToMenuHTML }],
    [['emergency'], { text: "For emergencies, please proceed to our Emergency Room immediately or call us at +63 88 8904412 / 09666522068.", buttons: backToMenuHTML }],
    [['thank', 'salamat', 'Thank you'], () => ({ text: `You're welcome, ${chatUserName.value || 'there'}! Is there anything else I can help you with?`, buttons: backToMenuHTML })],
    [['what is your name'], { text: "My name is RMCI Virtual Assistant. How can I assist you today?", buttons: backToMenuHTML }],
    [['what is my name', 'remember my name'], () => ({ text: `Your name is, ${chatUserName.value}! How can I assist you further?`, buttons: backToMenuHTML })],
    
    // Additional Website Content (FAQs, News, Specific Services)
    [['visiting hours', 'visit patient', 'visiting'], { text: "Our general visiting hours are from 10:00 AM to 8:00 PM daily. However, specific wards like the ICU may have different policies.", buttons: backToMenuHTML }],
    [['parking', 'park'], { text: "Yes, we offer free parking for our patients and visitors located at the front of the hospital building.", buttons: backToMenuHTML }],
    [['medical records', 'medical certificate', 'abstract', 'records'], { text: "To request medical records, please visit our Medical Records office from Monday to Saturday, 8:30 AM to 5:30 PM. Please bring a valid ID.", buttons: backToMenuHTML }],
    [['philhealth', 'konsulta', 'yakap', 'benefits'], { text: "Yes, we are PhilHealth accredited! We are also a provider for PhilHealth Konsulta and the Yakap (Embrace) implementation for maternity care.", buttons: backToMenuHTML }],
    [['smile train', 'cleft', 'operation'], { text: "We are partners with Smile Train to provide free cleft lip and palate surgeries. Please contact us to inquire about upcoming surgical missions.", buttons: backToMenuHTML }],
    [['ct scan', 'ultrasound', 'x-ray', 'xray', 'lab', 'laboratory', 'blood test'], { text: "Yes, we have fully equipped Laboratory and Radiology departments (CT Scan, X-Ray, Ultrasound). Check our <a href='/facilities'>Facilities</a> page for more info.", buttons: backToMenuHTML }],
    [['price', 'cost', 'how much', 'rates', 'magkano', 'bill'], { text: "You can check our transparent pricing list on our <a href='/pricing'>Pricing Page</a>.", buttons: backToMenuHTML, action: () => { router.push('/pricing'); setTimeout(() => { closeChat(); }, 2000); } }],
    
    // Detailed Hospital Info
    [['admission', 'admit', 'confinement', 'requirements'], { text: "For admission, please proceed to the Admitting Section. <br><br><strong>Requirements:</strong><br>1. Doctor's Admission Order<br>2. Valid ID<br>3. PhilHealth/HMO Card (if applicable)<br>4. Birth Certificate (for minors)", buttons: backToMenuHTML }],
    [['fasting', 'preparation', 'lab prep', 'fbs', 'lipid'], { text: "For blood tests like FBS and Lipid Profile, <strong>10-12 hours of fasting</strong> is usually required. Please drink only water during this period. Check with your doctor for specific instructions.", buttons: backToMenuHTML }],
    [['career', 'job', 'hiring', 'vacancy', 'work', 'apply'], { text: "We are always looking for dedicated professionals! Please submit your resume and application letter to <strong>revermedicalcenter.hr1@gmail.com</strong> or visit our Admin Office.", buttons: backToMenuHTML }],
    
    // Easter Eggs
    [['mama mary'], "The Mama Mary of Rever Medical Center is Keycel Rulida from Nurse Department!"],
    [['keycel'], "Keycel Rulida, a dedicated nurse from the Nursing Department, is fondly known as the “Mama Mary” of Rever Medical Center Inc. She captured the heart of Johnzyn, who deeply admires her kindness and grace.💙"],
    [['sir francis', 'francis'], "Sir Francis is our HMO Officer here at Rever Medical Center Inc. — the go-to person for all insurance and HMO concerns!"],
    [['joexander', 'quipanes', 'xander'], "Sir Joexander Quipanes is the Head of the Claims Department — the boss when it comes to PhilHealth and claim processing!"],
    [['alloius', 'arthur', 'alloy'], "Alloius Arthur or Alloyskie — the day one brother of Johnzyn! A true friend and solid companion from the start."],
    [['eazah'], "Eazah is Johnzyn’s bestie and his first lodi! Always supportive and full of positive vibes."],
    [['solh', 'sol', 'solfox'], "Ma’am Solh is the Head of the Billing Department — firm, smart, and always on top of every patient account detail!"],
    [['nova'], "Nova is from the Marketing Department — creative, friendly, and always ready to promote Rever Medical Center with passion!"],
    [['jasha'], "Jasha is part of the HR and Marketing team — energetic and dedicated to making RMCI a better workplace!"],
    [['christine'], "Christine is from HR — approachable, kind, and always making sure everyone in the hospital is doing great!"],
    [['val', 'sir val'], "Val is part of the IT Department — the tech wizard of Rever Medical Center Inc.! Always ready to fix, set up, and save the day when computers go wild. 💻⚡"],
    [['shaira', 'beshy', 'bestfriend shai'], "Shaira or that's my Tomboy is bestfriend and beshy of Johnzyn since birth 💖 Always there through ups and downs, supportive in every way, and one of the realest people who never fails to make things brighter!"],

    // HMO Logic - DITO YUNG REQUEST MO
    [['hmo', 'insurance', 'accredited', 'do you accept hmo?', 'do you accept hmo insurance?'], {
        text: "Yes, we accept HMO insurance.",
        typing: true,
        action: () => {
            setTimeout(() => {
                addMessage('bot', `<strong>THESE ARE THE ACCREDITED HMOs at REVER MEDICAL CENTER</strong><br><br>
1. 1COOPHEALTH<br>
2. MAXICARE<br>
3. INTELLICARE<br>
4. AVEGA<br>
5. MEDICARD<br>
6. COCOLIFE<br>
7. GENERALI<br>
8. LACSON & LACSON<br>
9. PACIFIC CROSS<br><br>
<strong>Monday to Saturday: 8am to 5pm only</strong>`, true, false, (msgId) => {
                    const msgIndex = messages.value.findIndex(m => m.id === msgId);
                    if (msgIndex !== -1) {
                        messages.value[msgIndex].content += backToMenuHTML;
                        saveHistory();
                        scrollToBottom();
                    }
                });
            }, 1000);
        }
    }]
]);

const findResponse = (input) => {
    const lowerInput = input.toLowerCase();
    
    for (const [keys, response] of responsesMap.entries()) {
        if (keys.some(key => lowerInput.includes(key))) {
            let result = typeof response === 'function' ? response() : response;
            if (typeof result === 'string') result = { text: result };
            
            if (result.action && typeof result.action === 'function') {
                result.action();
            }
            
            return {
                text: result.text,
                buttons: result.buttons,
                typing: result.typing !== false,
                hasQuickReplies: result.hasQuickReplies || false
            };
        }
    }
    
    return {
        text: "I'm sorry, I'm not sure how to answer that. You can try asking about our location, services, or contact number. For complex questions, please call us at +63 88 8904412.",
        typing: true,
        hasQuickReplies: false
    };
};

</script>

<style scoped>
/* Add your styles here or ensure they are global */
.rmci-chat-widget-container {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 1000;
    font-family: 'Inter', sans-serif;
}

.rmci-chat-bubble {
    width: 60px;
    height: 60px;
    background-color: var(--primary-color);
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    font-size: 28px;
    cursor: pointer;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    transition: transform 0.3s ease;
}

.rmci-chat-bubble:hover {
    transform: scale(1.1);
}

.rmci-chat-window {
    position: absolute;
    bottom: 80px;
    right: 0;
    width: 350px;
    height: 500px;
    background-color: white;
    border-radius: 15px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.15);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    transform-origin: bottom right;
    transform: scale(0);
    opacity: 0;
    transition: transform 0.3s ease, opacity 0.3s ease;
}

.rmci-chat-window.active {
    transform: scale(1);
    opacity: 1;
}

.rmci-chat-header {
    background-color: var(--primary-color);
    color: white;
    padding: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.rmci-chat-header p {
    margin: 0;
    font-weight: 600;
}

.rmci-chat-header-buttons button {
    background: none;
    border: none;
    color: white;
    cursor: pointer;
    font-size: 16px;
    margin-left: 10px;
}

.rmci-chat-body {
    flex: 1;
    padding: 15px;
    overflow-y: auto;
    background-color: #f9f9f9;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

/* Message Row Layout */
.rmci-message-row {
    display: flex;
    gap: 10px;
    margin-bottom: 5px;
    width: 100%;
}

.rmci-message-row.user {
    justify-content: flex-end;
}

.rmci-message-row.bot {
    justify-content: flex-start;
}

.rmci-bot-avatar-container {
    width: 35px;
    height: 35px;
    flex-shrink: 0;
    border-radius: 50%;
    overflow: hidden;
    background-color: #fff;
    border: 1px solid #eee;
    display: flex;
    align-items: center;
    justify-content: center;
}

.rmci-bot-avatar {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.rmci-message-wrapper {
    max-width: 85%;
    display: flex;
    flex-direction: column;
}

.rmci-chat-message {
    padding: 10px 15px;
    border-radius: 15px;
    font-size: 14px;
    line-height: 1.4;
    word-wrap: break-word;
    position: relative;
}

.rmci-chat-message.bot {
    background-color: #e9ecef;
    color: #333;
    border-bottom-left-radius: 5px;
}

.rmci-chat-message.user {
    background-color: var(--primary-color);
    color: white;
    border-bottom-right-radius: 5px;
}

.rmci-message-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 2px;
    padding: 0 2px;
}

.rmci-timestamp {
    font-size: 10px;
    color: #999;
}

.rmci-message-row.user .rmci-message-meta {
    justify-content: flex-end;
}

.rmci-input-area {
    padding: 10px;
    border-top: 1px solid #eee;
    display: flex;
    gap: 10px;
}

.rmci-chat-input-area {
    padding: 10px;
    border-top: 1px solid #eee;
    display: flex;
    gap: 10px;
    background-color: white;
}

.rmci-chat-input-area input {
    flex: 1;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 20px;
    outline: none;
}

.rmci-chat-input-area button {
    background-color: var(--primary-color);
    color: white;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    justify-content: center;
    align-items: center;
}

.rmci-chat-input-area button:disabled {
    background-color: #ccc;
    cursor: not-allowed;
}

/* Quick Replies Styles */
:deep(.rmci-quick-replies) {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    margin-top: 10px;
}

:deep(.rmci-quick-reply-btn) {
    background-color: white;
    border: 1px solid var(--primary-color);
    color: var(--primary-color);
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 12px;
    cursor: pointer;
    transition: all 0.2s;
}

:deep(.rmci-quick-reply-btn:hover) {
    background-color: var(--primary-color);
    color: white;
}

/* Typing Indicator */
.rmci-typing-indicator {
    background-color: #e9ecef;
    padding: 10px 15px;
    border-radius: 15px;
    border-bottom-left-radius: 5px;
    align-self: flex-start;
    display: flex;
    gap: 5px;
    width: fit-content;
}

.rmci-typing-indicator span {
    width: 8px;
    height: 8px;
    background-color: #999;
    border-radius: 50%;
    animation: bounce 1.4s infinite ease-in-out both;
}

.rmci-typing-indicator span:nth-child(1) { animation-delay: -0.32s; }
.rmci-typing-indicator span:nth-child(2) { animation-delay: -0.16s; }

@keyframes bounce {
    0%, 80%, 100% { transform: scale(0); }
    40% { transform: scale(1); }
}

/* Feedback Buttons */
.rmci-feedback-buttons {
    display: flex;
    gap: 5px;
    align-items: center;
}

.rmci-feedback-btn {
    background: none;
    border: none;
    color: #ccc;
    cursor: pointer;
    font-size: 12px;
    padding: 2px;
}

.rmci-feedback-btn:hover, .rmci-feedback-btn.selected {
    color: var(--primary-color);
}

.rmci-feedback-btn:disabled {
    cursor: default;
}

/* Responsive Styles */
@media (max-width: 480px) {
    .rmci-chat-widget-container {
        bottom: 15px;
        right: 15px;
    }

    .rmci-chat-window {
        width: 100vw;
        height: 100%; /* Use 100% to respect safe-area-insets on some devices */
        max-height: 100%;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        border-radius: 0;
    }
}

</style>
