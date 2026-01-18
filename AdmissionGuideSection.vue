<template>
    <div>
        <section class="rmci-admission-page-container">
            <div class="rmci-admission-header-container">
                <h1 class="rmci-admission-header">Admission Guide</h1>
                <p class="rmci-admission-paragraph">We are here to make your stay as comfortable as possible. Here is a simple guide based on our admission workflow.</p>
            </div>

            <div class="rmci-admission-content">
                <div class="rmci-info-cards">
                    <div class="rmci-info-card">
                        <i class="fa-solid fa-clipboard-check"></i>
                        <h4>Requirements</h4>
                        <ul>
                            <li>Doctor's Admission Order</li>
                            <li>Valid Government ID</li>
                            <li>PhilHealth ID / MDR</li>
                            <li>HMO Card & LOA (if applicable)</li>
                        </ul>
                    </div>
                    <div class="rmci-info-card">
                        <i class="fa-solid fa-suitcase-medical"></i>
                        <h4>What to Bring</h4>
                        <ul>
                            <li>Personal Toiletries</li>
                            <li>Extra Clothes (for patient & watcher)</li>
                            <li>Current Medications</li>
                            <li>Medical History / Records</li>
                        </ul>
                    </div>
                </div>

                <div class="rmci-timeline">
                <div class="rmci-step">
                    <div class="rmci-step-number">1</div>
                    <div class="rmci-step-details">
                        <h3>Admission & Interview</h3>
                        <p>Present your admission paper at the Admitting Office. You will undergo an initial interview and be asked to fill out the Admission Slip.</p>
                        <p>Our staff will orient you on the <strong>Php 15,000 credit limit</strong> for medication and your rights and responsibilities as a patient.</p>
                        <p>We will also check your PhilHealth status (validity, last usage, and diagnosis).</p>
                    </div>
                </div>
                
                <div class="rmci-step">
                    <div class="rmci-step-number">2</div>
                    <div class="rmci-step-details">
                        <h3>Room Settlement</h3>
                        <p>After the initial process, you may proceed to your assigned room to get settled.</p>
                        <p>Once you are settled, please <strong>return to the Admitting Section</strong> to complete the verification process.</p>
                    </div>
                </div>

                <div class="rmci-step">
                    <div class="rmci-step-number">3</div>
                    <div class="rmci-step-details">
                        <h3>PhilHealth Verification</h3>
                        <p>Our staff will verify your eligibility for PhilHealth services and inform you if any requirements are needed to update your records.</p>
                        <p>If cleared, you will proceed to fill out the <strong>Claim Signature Form (CSF)</strong> and PHIC member forms.</p>
                        <p>You will receive a signed <strong>green slip</strong>. Please pass this to the billing station as proof of your PhilHealth availment.</p>
                    </div>
                </div>

                <div class="rmci-step">
                    <div class="rmci-step-number">4</div>
                    <div class="rmci-step-details">
                        <h3>Partial Bill Payment</h3>
                        <p>Please be aware that if your credit limit is reached, you will be informed to settle a <strong>partial bill</strong> to ensure the continuous provision of medication and treatment.</p>
                    </div>
                </div>
                </div>
            </div>
            
            <div class="rmci-admission-footer">
                <p>For more inquiries, please contact our Admitting Section at <strong>(123) 456-7890</strong>.</p>
            </div>
        </section>
    </div>
</template>

<style scoped>
.rmci-admission-page-container {
    padding: 120px 20px 80px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    min-height: 100vh;
}
.rmci-admission-header-container {
    text-align: center;
    margin-bottom: 50px;
}
.rmci-admission-header {
    font-size: 2.5rem;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 15px;
}
.rmci-admission-paragraph {
    color: #666;
    font-size: 1.1rem;
}
.rmci-admission-content {
    max-width: 800px;
    margin: 0 auto;
    position: relative;
    padding-left: 0;
}
.rmci-info-cards {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 50px;
}
.rmci-info-card {
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}
.rmci-info-card i {
    font-size: 2rem;
    color: var(--primary-color);
    margin-bottom: 15px;
}
.rmci-info-card h4 {
    color: #1a1a1a;
    margin-bottom: 15px;
    font-size: 1.2rem;
}
.rmci-info-card ul {
    padding-left: 20px;
    margin: 0;
}
.rmci-info-card li {
    color: #666;
    margin-bottom: 8px;
}
.rmci-timeline {
    position: relative;
    padding-left: 20px;
}
.rmci-step {
    display: flex;
    gap: 20px;
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    margin-bottom: 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    transition: transform 0.3s ease;
    position: relative;
    z-index: 2;
}
.rmci-step:hover {
    transform: translateY(-5px);
}
.rmci-step-number {
    background-color: var(--primary-color);
    color: #fff;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    font-weight: bold;
    flex-shrink: 0;
}
.rmci-step-details h3 {
    margin: 0 0 10px 0;
    color: #1a1a1a;
}
.rmci-step-details p {
    margin: 0;
    color: #666;
    line-height: 1.6;
}
.rmci-admission-footer {
    text-align: center;
    margin-top: 50px;
    color: #666;
}

/* Connecting Line for Desktop */
@media (min-width: 601px) {
    .rmci-timeline::before {
        content: '';
        position: absolute;
        top: 30px;
        bottom: 30px;
        left: 55px; /* Adjust based on padding + half of circle width */
        width: 2px;
        background-color: #e0e0e0;
        z-index: 1;
    }
}

@media (max-width: 600px) {
    .rmci-info-cards {
        grid-template-columns: 1fr;
    }
    .rmci-step {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    .rmci-step-number {
        margin-bottom: 15px;
    }
}
</style>