<?php include 'includes/header.php'; ?>

<style>
/* Donate Page Styles */
.donate-hero {
    position: relative;
    min-height: 40vh;
    background: linear-gradient(135deg, #0F5A34 0%, #0A3D25 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    overflow: hidden;
}

.donate-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('https://www.transparenttextures.com/patterns/cubes.png');
    opacity: 0.05;
}

.donate-hero-content {
    position: relative;
    z-index: 2;
    max-width: 800px;
    padding: 60px 20px;
}

.donate-hero h1 {
    font-family: 'Cinzel', serif;
    font-size: 3rem;
    color: white;
    margin-bottom: 15px;
    text-shadow: 0 2px 10px rgba(0,0,0,0.3);
}

.donate-hero p {
    color: rgba(255,255,255,0.9);
    font-size: 1rem;
    max-width: 600px;
    margin: 0 auto;
}

/* Breadcrumb */
.donate-breadcrumb {
    background: white;
    padding: 15px 0;
    border-bottom: 1px solid #eee;
}

.donate-breadcrumb .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.donate-breadcrumb a {
    color: #0F5A34;
    text-decoration: none;
    transition: color 0.3s;
}

.donate-breadcrumb a:hover {
    color: #D4A017;
}

.donate-breadcrumb .separator {
    margin: 0 10px;
    color: #D4A017;
}

.donate-breadcrumb .current {
    color: #6B7280;
}

/* Main Container */
.donate-main {
    max-width: 1200px;
    margin: 0 auto;
    padding: 60px 20px;
}

/* Two Column Layout */
.donate-layout {
    display: flex;
    gap: 50px;
    flex-wrap: wrap;
}

.donate-form-section {
    flex: 1.5;
    min-width: 280px;
}

.donate-info-section {
    flex: 1;
    min-width: 280px;
    display: flex;
    flex-direction: column;
    gap: 25px;
}

/* Form Card */
.donate-card {
    background: white;
    border-radius: 24px;
    padding: 35px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.08);
}

.donate-card h2 {
    font-family: 'Cinzel', serif;
    font-size: 1.5rem;
    color: #0F5A34;
    margin-bottom: 10px;
}

.donate-card .form-subtitle {
    color: #6B7280;
    font-size: 0.85rem;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 1px solid #E5E7EB;
}

/* Donation Amounts */
.donation-amounts {
    margin-bottom: 25px;
}

.donation-amounts label {
    display: block;
    font-weight: 600;
    color: #1F2937;
    margin-bottom: 12px;
    font-size: 0.9rem;
}

.amount-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 15px;
}

.amount-btn {
    background: #F3F4F6;
    border: 2px solid transparent;
    padding: 12px 20px;
    border-radius: 12px;
    font-size: 1rem;
    font-weight: 700;
    color: #1F2937;
    cursor: pointer;
    transition: all 0.3s;
}

.amount-btn:hover {
    background: #E5E7EB;
    transform: translateY(-2px);
}

.amount-btn.active {
    background: #D4A017;
    color: #0F5A34;
    border-color: #B8860B;
}

.custom-amount {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 10px;
}

.custom-amount span {
    font-weight: 600;
    color: #1F2937;
}

.custom-amount input {
    flex: 1;
    padding: 12px 15px;
    border: 1px solid #E5E7EB;
    border-radius: 12px;
    font-size: 1rem;
    transition: all 0.3s;
}

.custom-amount input:focus {
    outline: none;
    border-color: #D4A017;
    box-shadow: 0 0 0 3px rgba(212,160,23,0.1);
}

/* Donation Type */
.donation-type {
    margin-bottom: 25px;
}

.donation-type label {
    display: block;
    font-weight: 600;
    color: #1F2937;
    margin-bottom: 12px;
    font-size: 0.9rem;
}

.type-buttons {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.type-btn {
    flex: 1;
    background: #F3F4F6;
    border: 2px solid transparent;
    padding: 12px 20px;
    border-radius: 12px;
    font-size: 0.9rem;
    font-weight: 600;
    color: #1F2937;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.type-btn i {
    font-size: 1rem;
}

.type-btn:hover {
    background: #E5E7EB;
}

.type-btn.active {
    background: #0F5A34;
    color: white;
}

/* Form Fields */
.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-weight: 600;
    color: #1F2937;
    margin-bottom: 8px;
    font-size: 0.85rem;
}

.form-group label .required {
    color: #EF4444;
    margin-left: 3px;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #E5E7EB;
    border-radius: 12px;
    font-size: 0.9rem;
    transition: all 0.3s;
    font-family: inherit;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #D4A017;
    box-shadow: 0 0 0 3px rgba(212,160,23,0.1);
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

/* Payment Methods */
.payment-methods {
    margin-bottom: 25px;
}

.payment-methods label {
    display: block;
    font-weight: 600;
    color: #1F2937;
    margin-bottom: 12px;
    font-size: 0.9rem;
}

.payment-icons {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.payment-option {
    flex: 1;
    background: #F3F4F6;
    border: 2px solid transparent;
    padding: 12px;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.payment-option i {
    font-size: 1.2rem;
}

.payment-option span {
    font-size: 0.85rem;
    font-weight: 500;
}

.payment-option:hover {
    background: #E5E7EB;
}

.payment-option.active {
    background: #0F5A34;
    color: white;
    border-color: #D4A017;
}

/* Submit Button */
.btn-submit-donate {
    width: 100%;
    background: linear-gradient(135deg, #D4A017, #B8860B);
    color: #0F5A34;
    padding: 14px;
    border: none;
    border-radius: 12px;
    font-size: 1rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.btn-submit-donate:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(212,160,23,0.3);
}

/* Info Cards */
.info-card {
    background: white;
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    border-left: 4px solid #D4A017;
}

.info-card h3 {
    font-family: 'Cinzel', serif;
    font-size: 1.1rem;
    color: #0F5A34;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.info-card p {
    color: #4B5563;
    line-height: 1.6;
    font-size: 0.85rem;
    margin-bottom: 15px;
}

.info-card ul {
    list-style: none;
    padding: 0;
}

.info-card ul li {
    padding: 8px 0 8px 25px;
    position: relative;
    color: #4B5563;
    font-size: 0.8rem;
}

.info-card ul li::before {
    content: '✓';
    position: absolute;
    left: 0;
    color: #D4A017;
    font-weight: bold;
}

.bank-details {
    background: #F8F9FA;
    border-radius: 12px;
    padding: 15px;
    margin-top: 10px;
}

.bank-details p {
    margin-bottom: 8px;
    font-size: 0.8rem;
}

.bank-details strong {
    color: #0F5A34;
}

/* Testimonial Card */
.testimonial-card {
    background: linear-gradient(135deg, #F8F9FA, #E8F1E7);
    border-radius: 20px;
    padding: 25px;
    text-align: center;
}

.testimonial-card i {
    font-size: 2rem;
    color: #D4A017;
    margin-bottom: 15px;
}

.testimonial-card p {
    font-style: italic;
    color: #4B5563;
    line-height: 1.6;
    margin-bottom: 15px;
}

.testimonial-card h4 {
    color: #0F5A34;
    font-size: 0.9rem;
}

/* Back to Top */
.back-to-top {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: #D4A017;
    color: #0F5A34;
    border: none;
    cursor: pointer;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s;
    z-index: 1000;
    font-size: 1.2rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    display: flex;
    align-items: center;
    justify-content: center;
}

.back-to-top.visible {
    opacity: 1;
    visibility: visible;
}

.back-to-top:hover {
    background: #B8860B;
    transform: translateY(-3px);
    color: white;
}

/* Responsive */
@media (max-width: 992px) {
    .donate-layout {
        flex-direction: column;
        gap: 30px;
    }
    
    .donate-hero h1 {
        font-size: 2.5rem;
    }
}

@media (max-width: 768px) {
    .donate-hero {
        min-height: 35vh;
    }
    
    .donate-hero h1 {
        font-size: 1.8rem;
    }
    
    .donate-main {
        padding: 40px 20px;
    }
    
    .donate-card {
        padding: 25px;
    }
    
    .donate-card h2 {
        font-size: 1.3rem;
    }
    
    .form-row {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .amount-buttons {
        gap: 10px;
    }
    
    .amount-btn {
        padding: 10px 16px;
        font-size: 0.9rem;
    }
    
    .type-buttons {
        flex-direction: column;
    }
    
    .payment-icons {
        flex-direction: column;
    }
    
    .back-to-top {
        bottom: 20px;
        right: 20px;
        width: 42px;
        height: 42px;
        font-size: 1rem;
    }
}

@media (max-width: 480px) {
    .donate-hero h1 {
        font-size: 1.4rem;
    }
    
    .donate-hero p {
        font-size: 0.85rem;
    }
    
    .donate-card {
        padding: 20px;
    }
    
    .donate-card h2 {
        font-size: 1.2rem;
    }
    
    .amount-btn {
        padding: 8px 14px;
        font-size: 0.85rem;
    }
}
</style>

<!-- DONATE HERO SECTION -->
<section class="donate-hero">
    <div class="donate-hero-content">
        <h1>Support the Mission</h1>
        <p>Your generosity helps us continue the work of evangelization, education, and social service in the Archdiocese of Zamboanga.</p>
    </div>
</section>

<!-- BREADCRUMB -->
<div class="donate-breadcrumb">
    <div class="container">
        <a href="index.php">Home</a>
        <span class="separator">/</span>
        <span class="current">Donate</span>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="donate-main">
    <div class="donate-layout">
        <!-- DONATION FORM SECTION -->
        <div class="donate-form-section">
            <div class="donate-card">
                <h2>Make a Donation</h2>
                <div class="form-subtitle">Your gift makes a difference in the lives of many.</div>
                
                <form id="donationForm" action="donate-process.php" method="POST">
                    <!-- Donation Amount -->
                    <div class="donation-amounts">
                        <label>Donation Amount</label>
                        <div class="amount-buttons">
                            <button type="button" class="amount-btn" data-amount="500">₱500</button>
                            <button type="button" class="amount-btn" data-amount="1000">₱1,000</button>
                            <button type="button" class="amount-btn" data-amount="2500">₱2,500</button>
                            <button type="button" class="amount-btn" data-amount="5000">₱5,000</button>
                            <button type="button" class="amount-btn" data-amount="10000">₱10,000</button>
                        </div>
                        <div class="custom-amount">
                            <span>Other:</span>
                            <input type="number" name="custom_amount" id="customAmount" placeholder="Enter amount" min="50">
                        </div>
                        <input type="hidden" name="amount" id="selectedAmount" value="">
                    </div>
                    
                    <!-- Donation Type -->
                    <div class="donation-type">
                        <label>Donation Type</label>
                        <div class="type-buttons">
                            <button type="button" class="type-btn" data-type="one-time"><i class="fas fa-hand-holding-heart"></i> One Time</button>
                            <button type="button" class="type-btn" data-type="monthly"><i class="fas fa-calendar-alt"></i> Monthly</button>
                        </div>
                        <input type="hidden" name="donation_type" id="selectedType" value="one-time">
                    </div>
                    
                    <!-- Personal Information -->
                    <div class="form-row">
                        <div class="form-group">
                            <label>Full Name <span class="required">*</span></label>
                            <input type="text" name="fullname" required placeholder="Enter your full name">
                        </div>
                        <div class="form-group">
                            <label>Email Address <span class="required">*</span></label>
                            <input type="email" name="email" required placeholder="your@email.com">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="tel" name="phone" placeholder="(062) 123-4567">
                        </div>
                        <div class="form-group">
                            <label>Parish / Organization</label>
                            <input type="text" name="parish" placeholder="e.g., Metropolitan Cathedral">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" name="address" placeholder="Your complete address">
                    </div>
                    
                    <!-- Special Intentions -->
                    <div class="form-group">
                        <label>Special Intentions (Optional)</label>
                        <textarea name="intentions" rows="3" placeholder="Please let us know your prayer intentions or dedication for this donation..."></textarea>
                    </div>
                    
                    <!-- Payment Method -->
                    <div class="payment-methods">
                        <label>Payment Method</label>
                        <div class="payment-icons">
                            <div class="payment-option active" data-payment="gcash">
                                <i class="fas fa-mobile-alt"></i>
                                <span>GCash</span>
                            </div>
                            <div class="payment-option" data-payment="bank">
                                <i class="fas fa-university"></i>
                                <span>Bank Transfer</span>
                            </div>
                            <div class="payment-option" data-payment="paypal">
                                <i class="fab fa-paypal"></i>
                                <span>PayPal</span>
                            </div>
                        </div>
                        <input type="hidden" name="payment_method" id="selectedPayment" value="gcash">
                    </div>
                    
                    <!-- Submit Button -->
                    <button type="submit" class="btn-submit-donate">
                        <i class="fas fa-heart"></i> Proceed to Donate
                    </button>
                </form>
            </div>
        </div>
        
        <!-- DONATION INFO SECTION -->
        <div class="donate-info-section">
            <!-- Why Donate Card -->
            <div class="info-card">
                <h3><i class="fas fa-hand-holding-heart"></i> Why Donate?</h3>
                <p>Your generous contributions support:</p>
                <ul>
                    <li>Formation of seminarians and clergy</li>
                    <li>Social action programs for the poor</li>
                    <li>Maintenance of churches and shrines</li>
                    <li>Youth and family ministry initiatives</li>
                    <li>Catholic education and scholarship programs</li>
                </ul>
            </div>
            
            <!-- Bank Details Card -->
            <div class="info-card">
                <h3><i class="fas fa-university"></i> Bank Details</h3>
                <div class="bank-details">
                    <p><strong>Account Name:</strong> Archdiocese of Zamboanga</p>
                    <p><strong>Bank:</strong> BDO Unibank</p>
                    <p><strong>Account Number:</strong> 1234-5678-9012</p>
                    <p><strong>SWIFT Code:</strong> BNORPHMM</p>
                </div>
                <div class="bank-details" style="margin-top: 10px;">
                    <p><strong>Account Name:</strong> Archdiocese of Zamboanga</p>
                    <p><strong>Bank:</strong> Metrobank</p>
                    <p><strong>Account Number:</strong> 9876-5432-1098</p>
                </div>
            </div>
            
            <!-- GCash Details Card -->
            <div class="info-card">
                <h3><i class="fas fa-mobile-alt"></i> GCash / PayMaya</h3>
                <div class="bank-details">
                    <p><strong>GCash Number:</strong> 0912-345-6789</p>
                    <p><strong>Account Name:</strong> Archdiocese of Zamboanga</p>
                </div>
            </div>
            
            <!-- Tax Benefits Card -->
            <div class="info-card">
                <h3><i class="fas fa-receipt"></i> Tax Benefits</h3>
                <p>Donations to the Archdiocese of Zamboanga are tax-deductible. You will receive an official receipt for your contribution.</p>
            </div>
            
            <!-- Testimonial Card -->
            <div class="testimonial-card">
                <i class="fas fa-quote-left"></i>
                <p>"Supporting the Archdiocese is my way of giving back to the Church that has nurtured my faith. Every donation, no matter how small, makes a difference."</p>
                <h4>- Maria Santos, Parishioner</h4>
            </div>
        </div>
    </div>
</div>

<!-- BACK TO TOP BUTTON -->
<button class="back-to-top" id="backToTop"><i class="fas fa-chevron-up"></i></button>

<script>
    // Back to Top functionality
    const backToTopBtn = document.getElementById('backToTop');
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 300) {
            backToTopBtn.classList.add('visible');
        } else {
            backToTopBtn.classList.remove('visible');
        }
    });
    
    backToTopBtn.addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    
    // Donation Amount Selection
    const amountBtns = document.querySelectorAll('.amount-btn');
    const customAmount = document.getElementById('customAmount');
    const selectedAmount = document.getElementById('selectedAmount');
    
    amountBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            amountBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            customAmount.value = '';
            selectedAmount.value = this.getAttribute('data-amount');
        });
    });
    
    customAmount.addEventListener('input', function() {
        amountBtns.forEach(b => b.classList.remove('active'));
        selectedAmount.value = this.value;
    });
    
    // Donation Type Selection
    const typeBtns = document.querySelectorAll('.type-btn');
    const selectedType = document.getElementById('selectedType');
    
    typeBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            typeBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            selectedType.value = this.getAttribute('data-type');
        });
    });
    
    // Payment Method Selection
    const paymentOptions = document.querySelectorAll('.payment-option');
    const selectedPayment = document.getElementById('selectedPayment');
    
    paymentOptions.forEach(option => {
        option.addEventListener('click', function() {
            paymentOptions.forEach(o => o.classList.remove('active'));
            this.classList.add('active');
            selectedPayment.value = this.getAttribute('data-payment');
        });
    });
    
    // Form Submission
    const donationForm = document.getElementById('donationForm');
    donationForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validate amount
        const amount = selectedAmount.value;
        if (!amount || amount < 50) {
            alert('Please enter a valid donation amount (minimum ₱50).');
            return;
        }
        
        // Validate name and email
        const fullname = document.querySelector('input[name="fullname"]').value;
        const email = document.querySelector('input[name="email"]').value;
        
        if (!fullname || !email) {
            alert('Please fill in your name and email address.');
            return;
        }
        
        // Show success message
        alert('Thank you for your generous donation! You will be redirected to the payment gateway.');
        
        // Here you would redirect to payment gateway or process the donation
        // window.location.href = 'payment-gateway.php';
    });
</script>

<?php include 'includes/footer.php'; ?>