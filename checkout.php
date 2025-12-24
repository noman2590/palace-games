<?php
/*
* Template Name: Xola Checkout
*/

$xola_base_url = get_field('api_mode', 'option');
$xola_seller_id = get_field('seller_id', 'option');
$xola_api_version = get_field('api_version', 'option');
$stripe_public_key = get_field('stripe_public_key_live', 'option');

if( str_contains( $xola_base_url, 'sandbox' ) ) {
    $stripe_public_key = get_field('stripe_public_key_test', 'option');
}

get_header();
?>
<div class="terms-popup-overlay" style="display:none;">
    <div class="terms-popup">
      <div class="popup-content">
          
          
          <h3>TERMS & CONDITIONS</h3>
		  
		  <strong>Minimum Age:</strong>
		  <p>All escape rooms have a minimum GROUP age of 16 years old. You may NOT book a room for a group of players that are younger than the room's minimum group age. **An adult chaperone MUST be present and involved (in the room) with any group with players under 18. They will count towards the player total.** You may have players younger if the majority of the group are adults.</p>

		  <strong>Cancellation and Rescheduling Policy:</strong>

		  <p>If you need to cancel or reschedule your reservation, please contact us as soon as possible!</p>

		  <p>5+ days notice: Eligible for a full refund to credit card (minus non-refundable $25 per room booking fee). Booking fees are nonrefundable.</p>
		  
		  <p>Less than 5 days notice: Eligible for full store credit. Store credits are non-refundable and do not expire.</p>

		  <p>*Please note no cash / credit card refunds available with less than 5 days notice.</p>

		  <p>You can reschedule your reservation by clicking “manage this booking” in your confirmation email up to 7 days prior to your reservation start time.</p>

		  <p>If you need to cancel your reservation or reschedule with less than 7  days notice, please call or email us to make these changes to your reservation.</p>

		  <p>Please call our main customer support line (415-997-8522 x 2) or email escape@palace-games.com and not individual members of our team, so we can ensure cancellations and reschedules are handled in a timely manner.</p>

		  <p>Cancellation and rescheduling requests made after 8 PM will be counted as submitted the next morning.</p>

          <button class="close-terms"><i class="fas fa-times"></i></button>
      </div>
    </div>
  </div>
<!-- Main Content -->
<main class="main-content">
    <!-- Booking Progress -->
    <section class="booking-progress">
        <h2>BOOKING DETAILS</h2>
        <div class="progress-steps">
            <div class="step active" data-step="1">
                <span class="step-number">1</span>
            </div>
            <div class="step-connector"></div>
            <div class="step" data-step="2">
                <span class="step-number">2</span>
            </div>
            <div class="step-connector"></div>
            <div class="step" data-step="3">
                <span class="step-number">3</span>
            </div>
        </div>
    </section>

    <!-- Booking Content -->
    <section class="booking-content">

        <!-- Right Side - Room Details -->
        <div class="booking-container">
            <div class="room-detail-main" style="display:none">
                <div class="room-details">

                    <div class="room-image">
                        <img src="" alt="" />
                    </div>
                    
                    <div class="room-info">
                        <div class="detail-col">
                            <h3 class="room-title"></h3>
                            <span class="detail-label">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0_1139_1809)"><path d="M8 0C6.40935 0.00211004 4.88445 0.634929 3.75969 1.75969C2.63493 2.88445 2.00211 4.40935 2 6C2 10.3075 7.59 15.7025 7.8275 15.93C7.8737 15.9749 7.93558 16 8 16C8.06442 16 8.1263 15.9749 8.1725 15.93C8.41 15.7025 14 10.3075 14 6C13.9979 4.40935 13.3651 2.88445 12.2403 1.75969C11.1155 0.634929 9.59065 0.00211004 8 0ZM8 8.75C7.4561 8.75 6.92442 8.58871 6.47218 8.28654C6.01995 7.98437 5.66747 7.55488 5.45933 7.05238C5.25119 6.54988 5.19673 5.99695 5.30284 5.4635C5.40895 4.93005 5.67086 4.44005 6.05546 4.05546C6.44005 3.67086 6.93005 3.40895 7.4635 3.30284C7.99695 3.19673 8.54988 3.25119 9.05238 3.45933C9.55488 3.66747 9.98437 4.01995 10.2865 4.47218C10.5887 4.92442 10.75 5.4561 10.75 6C10.7496 6.72921 10.4597 7.42843 9.94406 7.94406C9.42843 8.45969 8.72921 8.74956 8 8.75Z" fill="black" /></g>
                                    <defs><clipPath id="clip0_1139_1809"><rect width="16" height="16" fill="white" /></clipPath></defs>
                                </svg>
                            </span>
                        </div>

                        <div class="booking-details">
                            <div class="detail-row">
                                <span class="date"></span>
                                <span class="time"></span>
                            </div>

                            <div class="detail-row">
                                <span class="price"></span>
                            </div>
                            <button class="promo-btn">Add Promo/Gift Code</button>
                        </div>
						
						<div class="promo-btn-applied" style="display: none;">
							<p> Promo code applied: <span></span></p>
						</div>
                    </div>
                </div>

                <div class="promo-code-main" style="display:none;">
                    <form id="promocode">
                        <div class="form-group promo-code">
                            <input type="text" id="promo" name="promo" placeholder="Promo code or gift card" required>
                        </div>
                        <div class="continue-btn-main promo-btn-main">
                            <button type="submit" class="continue-btn promo-apply ">APPLY</button>
                        </div>
                    </form>
                </div>

                <div class="booking-btn-main"> 
                    <a class="edit-booking-btn" href="<?php echo site_url();?>/experiences/">EDIT BOOKING</a>
                </div>
            </div>


            <!-- Right Side - Contact Form -->
            <div class="contact-form" style="display:none">
                <h3>CONTACT INFO</h3>

                <form id="contactForm">
                    <div class="form-group">
                        <label for="fullName">Full Name</label>
                        <input type="text" id="fullName" name="fullName" placeholder="First Last">
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="username@email.com">
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" placeholder="123 - 456 - 7890">
                    </div>
                    <div class="continue-btn-main">
                        <button type="submit" class="continue-btn">CONTINUE TO PAYMENT</button>
                    </div>
                </form>

                <p class="disclaimer">Each room reservation accommodates a maximum of 8 players. Recommended minimum of 4 players. Recommended for ages 16+. Players under 18 MUST be accompanied by an adult chaperone. Questions? Call us at <a href="tel:415-997-8522">415-997-8522</a>.</p>
            </div>
            
            <div class="payment-form" style="display:none">
				
				

				
                <h3>PAYMENT INFO</h3>
				
				<form id="payment-form">
            <div class="form-group cardholder-name">
                <label for="cardholder-name">Cardholder’s Name</label>
                <input id="cardholder-name" type="text" placeholder="Name as appears on card" class="form-input">
            </div>
            <div class="form-group cardnumber-div">
                <label for="card-number-element">Card Number</label>
                <div id="card-number-element" class="form-input"></div>
				<svg width="23" height="17" viewBox="0 0 23 17" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M21.62 0.679993H1.38C0.619158 0.679993 0 1.29915 0 2.05999V4.35999H23V2.05999C23 1.29915 22.3808 0.679993 21.62 0.679993Z" fill="#a5a5a5"/>
					<path d="M0 14.94C0 15.7008 0.619158 16.32 1.38 16.32H21.62C22.3808 16.32 23 15.7008 23 14.94V7.12H0V14.94ZM4.14 9.88H12.42C12.6739 9.88 12.88 10.0861 12.88 10.34C12.88 10.5939 12.6739 10.8 12.42 10.8H4.14C3.8861 10.8 3.68 10.5939 3.68 10.34C3.68 10.0861 3.8861 9.88 4.14 9.88ZM4.14 11.72H8.74C8.9939 11.72 9.2 11.9261 9.2 12.18C9.2 12.4339 8.9939 12.64 8.74 12.64H4.14C3.8861 12.64 3.68 12.4339 3.68 12.18C3.68 11.9261 3.8861 11.72 4.14 11.72Z" fill="#a5a5a5"/>
				</svg>
            </div>
            <div class="form-group three-col-main">
                <div class="expire-main">
                    <label for="card-expiry-element">Expiration</label>
                    <div id="card-expiry-element" class="form-input"></div>
                </div>
                <div class="cvv-main">
                    <label for="card-cvc-element">CVV</label>
                    <div id="card-cvc-element" class="form-input"></div>
                </div>
                <div class="zipcode-main">
                    <label for="postal-code-element">Zip Code</label>
                    <div id="postal-code-element" class="form-input"></div>
                </div>
            </div>
            <div id="payment-request-button" class="disabled-pay-btns" style="display: none; margin-bottom: 20px;">
                <!-- Payment Request Button (Apple Pay/Google Pay) will be mounted here -->
            </div>
			<div class="form-group terms-checkbox">
                <label>
                    <input type="checkbox" id="terms-checkbox">
                    I agree to the <a href="#" id="terms-link">Terms and Conditions</a>
                </label>
            </div>
		    <div id="error-message" class="error-message"></div>
			<div class="continue-btn-main">
	            <button type="submit" id="submit-payment" class="continue-btn disabled">PAY NOW</button>
			</div>
            
        </form>

                <p class="disclaimer">Each room reservation accommodates a maximum of 8 players. Recommended minimum of 4 players. Recommended for ages 16+. Players under 18 MUST be accompanied by an adult chaperone. Questions? Call us at <a href="tel:415-997-8522">415-997-8522</a>.</p>
            </div>
        </div>
    </section>
</main>

<script>
// Function to get URL parameters
function getUrlParams() {
    const url = new URL(window.location.href);
    return {
        experience: url.searchParams.get('experience'),
        time: url.searchParams.get('time'),
        date: url.searchParams.get('date')
    };
}

// Function to format date
function formatDate(dateStr) {
    const [year, month, day] = dateStr.split('-');
    return `${month}/${day}/${year}`;
}

// Function to format time
function formatTime(timeStr) {
    const hour = parseInt(timeStr.slice(0, 2));
    const minutes = timeStr.slice(2);
    const period = hour >= 12 ? 'PM' : 'AM';
    const formattedHour = hour % 12 || 12;
    return `${formattedHour}:${minutes}${period}`;
}

// Function to show loading message
function showLoadingMessage(container) {
    const loadingDiv = document.createElement('div');
    loadingDiv.className = 'loading-container';
    loadingDiv.innerHTML = `<p>Loading Real-time Availability</p><div class="loading-spinner"></div>`;
    container.appendChild(loadingDiv);
}

// Function to remove loading message
function removeLoadingMessage(container) {
    const loadingDiv = container.querySelector('.loading-container');
    if (loadingDiv) {
        loadingDiv.remove();
    }
}

// Function to fetch experience data and update DOM
async function fetchAndUpdateExperience() {
    const params = getUrlParams();

    const apiBaseUrl = '<?php echo $xola_base_url; ?>';
    const xolaSellerId = '<?php echo $xola_seller_id; ?>';
    const xolaApiVersion = '<?php echo $xola_api_version; ?>';
	
	localStorage.setItem("customer_name", '');
	localStorage.setItem("customer_email", '');
	localStorage.setItem("customer_phone", '');
	localStorage.setItem("experience_id", '');
	localStorage.setItem("experience_time", '');
	localStorage.setItem("experience_date", '');
	localStorage.setItem("experience_name", '');
	localStorage.setItem("experience_template_id", '');
	localStorage.setItem("experience_template_code", '');
	localStorage.setItem("experience_template_type", '');
	localStorage.setItem("experience_price", '');
    localStorage.setItem("experience_price_basic", '');
	localStorage.setItem("experience_price_discounted", '');
	localStorage.setItem("applied_coupon", '');
	localStorage.setItem("discount_type", '');
	localStorage.setItem("purchase_id", '');
	localStorage.setItem("client_secret", '');
	localStorage.setItem("organizer_api_key", '');
	localStorage.setItem("experience_image", '');
	localStorage.setItem("auto_commit", '');
    
    // Check if all required parameters exist
    if (!params.experience || !params.time || !params.date) {
        console.error('Missing required URL parameters');
        return;
    }
	
	localStorage.setItem("experience_id", params.experience);
	localStorage.setItem("experience_time", params.time);
	localStorage.setItem("experience_date", params.date);

    // Get containers
    const roomDetailMain = document.querySelector('.room-detail-main');
    const contactFormContainer = document.querySelector('.contact-form');
    const paymentFormContainer = document.querySelector('.payment-form');
	const bookingContainer = document.querySelector('.booking-container');
	const promoBtnContainer = document.querySelector('.promo-btn');
	const promoCodeMain = document.querySelector('.promo-code-main');
	
    if (!roomDetailMain || !contactFormContainer) {
        console.error('Required containers not found');
        return;
    }

    // Show loading message
    bookingContainer.classList.add('flex');
	bookingContainer.classList.remove('grid');
	
    showLoadingMessage(bookingContainer);
	//return;

    try {
        const response = await fetch(`${apiBaseUrl}/api/experiences/${params.experience}?seller=${xolaSellerId}`);
        const data = await response.json();
        
        // Remove loading message
        removeLoadingMessage(document.querySelector('.booking-container'));

        // Show containers after successful fetch
        roomDetailMain.style.display = 'block';
        contactFormContainer.style.display = 'block';
		
		bookingContainer.classList.add('grid');
		bookingContainer.classList.remove('flex');

        // Update the DOM with fetched data
        const roomDetails = roomDetailMain.querySelector('.room-details');
        const roomInfo = roomDetails.querySelector('.room-info');
        const bookingDetails = roomInfo.querySelector('.booking-details');
        
        // Update title
        const titleElement = roomInfo.querySelector('.room-title');
        if (data.name && titleElement) {
            titleElement.innerHTML = data.name.replace(/Escape Room/gi, '').trim().toUpperCase() + '<br> Escape Room';
			localStorage.setItem("experience_name", data.name.replace(/Escape Room/gi, '').trim().toUpperCase());
        }

        // Update date and time
        const dateElement = bookingDetails.querySelector('.date');
        const timeElement = bookingDetails.querySelector('.time');
        if (dateElement && timeElement) {
            dateElement.textContent = formatDate(params.date);
            timeElement.textContent = formatTime(params.time);
        }
		
		// Update location
		const locartionElement = document.querySelector('.detail-label');
		const locationText = document.createTextNode('Palace of Fine Arts');
		locartionElement.appendChild(locationText);

        // Update price from catalog item with name "Room"
        const priceElement = bookingDetails.querySelector('.price');
        if (data.catalog && data.catalog.items && priceElement) {
            const roomItem = data.catalog.items.find(item => item.name === "Room");
            if (roomItem && roomItem.prices && roomItem.prices.priceWithTaxesAndFees) {
                priceElement.textContent = `$${roomItem.prices.priceWithTaxesAndFees.min}`;
				localStorage.setItem("experience_price", roomItem.prices.priceWithTaxesAndFees.min);
				localStorage.setItem("experience_price_basic", roomItem.prices.price.min);
            }
			
			if(roomItem && roomItem.template) {
				localStorage.setItem("experience_template_id", roomItem.template.id);
				localStorage.setItem("experience_template_code", roomItem.template.code);
				localStorage.setItem("experience_template_type", roomItem.template.type);
			}
        }

        // Update image if available
        const roomImage = roomDetails.querySelector('.room-image img');
        if (data.medias && data.medias.length > 0 && roomImage) {
            // roomImage.src = data.medias[0].src;
			const cleanSrc = data.medias[0].src.split('?')[0];
			roomImage.src = cleanSrc;
            roomImage.alt = data.name || 'Experience Image';
			localStorage.setItem("experience_image", cleanSrc);
        }

        // Map API response to GA4 item format (adjust based on your API response structure)
        const xola_line_item = {
            item_id: data.id || 'game123',
            item_name: localStorage.getItem('experience_name') || 'Palace Games',
            price: parseFloat(localStorage.getItem('experience_price')) || 0.0,
            quantity: 1
        };

        const measurementId = 'G-9VMGDDHHYN'; // Replace with your GA4 Measurement ID
        const apiSecret = 'CWXZ0yzFQGyXgE1MudLkNQ'; // Replace with your GA4 API Secret
        const endpointURL = `https://www.google-analytics.com/mp/collect?measurement_id=${measurementId}&api_secret=${apiSecret}`;

        // Get or generate client ID for user tracking
        const clientId = localStorage.getItem('ga_client_id') || crypto.randomUUID();
        localStorage.setItem('ga_client_id', clientId);

        console.log(xola_line_item);
        // Send add_to_cart event to GA4
        const gaResponse = await fetch(endpointURL, {
        method: 'POST',
        body: JSON.stringify({
            client_id: clientId,
            events: [{
            name: 'add_to_cart',
            params: {
                currency: 'USD', // Required if value is set
                value: xola_line_item.price * xola_line_item.quantity, // Total value
                items: [xola_line_item],
                engagement_time_msec: 1,
                <?php if (str_contains($xola_base_url, 'sandbox')) : ?>
                debug_mode: true
                <?php endif; ?>
            }
            }]
        })
        });

        if (!gaResponse.ok) {
            console.error('Add to cart event failed:', gaResponse.statusText);
        } else {
            console.log('Add to cart event sent successfully');
        }


    } catch (error) {
        console.error('Error fetching experience data:', error);
        // Remove loading message on error
        removeLoadingMessage(document.querySelector('.booking-container'));
    }
	
	// Form validation and submission
    const contactForm = document.getElementById('contactForm');
    const inputs = contactForm.querySelectorAll('input');

    // Add input validation
    inputs.forEach(input => {
      input.addEventListener('blur', validateInput);
      input.addEventListener('input', clearError);
    });

    function validateInput(e) {
        const input = e.target;
        const value = input.value.trim();

        // Remove existing error styling
        input.classList.remove('error');
		
		// Empty check first
		if (!value) {
			showInputError(input, 'This field is required');
			return; // Stop further validation
		}

        // Validate based on input type
        switch (input.type) {
            case 'email':
            if (value && !isValidEmail(value)) {
                showInputError(input, 'Please enter a valid email address');
            }
            break;
            case 'tel':
            if (value && !isValidPhone(value)) {
                showInputError(input, 'Please enter a valid phone number');
            }
            break;
            case 'text':
            if (input.name === 'fullName' && value && !isValidName(value)) {
                showInputError(input, 'Please enter your full name');
            }
            break;
        }
    }

    function clearError(e) {
        const input = e.target;
        input.classList.remove('error');
        const errorMsg = input.parentNode.querySelector('.error-message');
        if (errorMsg) {
            errorMsg.remove();
        }
    }

    function showInputError(input, message) {
        input.classList.add('error');

        // Remove existing error message
        const existingError = input.parentNode.querySelector('.error-message');
        if (existingError) {
            existingError.remove();
        }

        // Add new error message
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.textContent = message;
        input.parentNode.appendChild(errorDiv);
    }

    // Form submission
    contactForm.addEventListener('submit', function (e) {
        e.preventDefault();

        let isValid = true;
        const formData = new FormData(contactForm);

        // Validate all fields
        inputs.forEach(input => {
            const value = input.value.trim();

            if (!value) {
                showInputError(input, 'This field is required');
                isValid = false;
            } else {
            // Specific validations
            switch (input.type) {
                case 'email':
                if (!isValidEmail(value)) {
                    showInputError(input, 'Please enter a valid email address');
                    isValid = false;
                }
                break;
                case 'tel':
                if (!isValidPhone(value)) {
                    showInputError(input, 'Please enter a valid phone number');
                    isValid = false;
                }
                break;
                case 'text':
                if (input.name === 'fullName' && !isValidName(value)) {
                    showInputError(input, 'Please enter your full name');
                    isValid = false;
                }
                break;
            }
            }
        });

        if (isValid) {
            // Simulate form submission
            const submitBtn = contactForm.querySelector('.continue-btn');
            const originalText = submitBtn.textContent;

            submitBtn.textContent = 'PROCESSING...';
            submitBtn.disabled = true;

            // Save to localStorage
            const nameInput = contactForm.querySelector('[name="fullName"]');
            const emailInput = contactForm.querySelector('[name="email"]');
            const phoneInput = contactForm.querySelector('[name="phone"]');
            const paymentDiscountType = localStorage.getItem('discount_type');

            const form = document.getElementById('payment-form');
            const submitPayment = document.getElementById('submit-payment');
            const submitPaymentButtons = document.getElementById('payment-request-button');
            const checkbox = document.getElementById('terms-checkbox');
            
            let discountLineItem;
            if(paymentDiscountType == 'xola') {
                discountLineItem = 'coupon_line_item';
            }
            else {
                discountLineItem = 'payment_line_item';
            }
            console.log('discountLineItem: ' + discountLineItem);

            localStorage.setItem("customer_name", nameInput.value.trim());
            localStorage.setItem("customer_email", emailInput.value.trim());
            localStorage.setItem("customer_phone", phoneInput.value.trim());

            const roomImageSrc = localStorage.getItem("experience_image");
            const roomTimeRaw = localStorage.getItem("experience_time");
            const experienceDate = localStorage.getItem("experience_date");
            const experienceName = localStorage.getItem("experience_name");
            const discountType = localStorage.getItem("discount_type");
            const appliedCoupon = localStorage.getItem("applied_coupon");
            const experienceActual = localStorage.getItem("experience_price");
            const experienceDiscounted = localStorage.getItem("experience_price_discounted");

            // Construct return_url with custom parameters
            const urlParams = new URLSearchParams({
                roomImageSrc: roomImageSrc || '',
                roomTimeRaw: roomTimeRaw || '',
                experienceDate: experienceDate || '',
                experienceName: experienceName || '',
                appliedCoupon: appliedCoupon || '',
                experienceActual: experienceActual || '',
                experienceDiscounted: experienceDiscounted || '',
                discountType: discountType || '',
                // redirect_status: 'succeeded',
            });

            const returnUrl = `https://palace-games.com/thank-you/?${urlParams.toString()}`;

            // GA4 setup (same as add_to_cart)
            const measurementIdCheckout = 'G-9VMGDDHHYN';
            const apiSecretCheckout = 'CWXZ0yzFQGyXgE1MudLkNQ';
            const endpointURLCheckout = `https://www.google-analytics.com/mp/collect?measurement_id=${measurementIdCheckout}&api_secret=${apiSecretCheckout}`;
            const clientIdCheckout = localStorage.getItem('ga_client_id_checkout') || crypto.randomUUID();
            localStorage.setItem('ga_client_id_checkout', clientIdCheckout);

            // Map item for GA4 begin_checkout event (consistent with add_to_cart)
            const xola_line_item_checkout = {
                item_id: localStorage.getItem('experience_id') || 'game123',
                item_name: localStorage.getItem('experience_name') || 'Palace Games',
                price: parseFloat(localStorage.getItem('experience_price')) || 0.0,
                price: (localStorage.getItem('applied_coupon') && localStorage.getItem('applied_coupon') !== '' 
                    ? parseFloat(localStorage.getItem('experience_price_discounted')) || 0.0 
                    : parseFloat(localStorage.getItem('experience_price')) || 0.0),
                quantity: 1
            };
            
            if(experienceDiscounted !== '0' && experienceDiscounted !== 0) {
                // Prepare API request to Xola
                const purchaseData = {
                amount: 0,
                balance: 0,
                currency: "USD",
                notes: [],
                    items: [
                        {
                            quantity: 1,
                            amount: 0,
                            privacy: "private",
                            guests: [],
                            form: {
                                fields: [],
                                organizerOnly: false
                            },
                            lineItems: (() => {
                                if (localStorage.getItem('applied_coupon') !== '' && paymentDiscountType === 'xola') {
                                    return [
                                        {
                                            template: {
                                                id: localStorage.getItem('experience_template_id'),
                                                code: localStorage.getItem('experience_template_code'),
                                                type: localStorage.getItem('experience_template_type')
                                            },
                                            quantity: 1
                                        },
                                        {
                                            object: 'coupon_line_item',
                                            code: localStorage.getItem('applied_coupon')
                                        }
                                    ];
                                } else {
                                    return [
                                        {
                                            template: {
                                                id: localStorage.getItem('experience_template_id'),
                                                code: localStorage.getItem('experience_template_code'),
                                                type: localStorage.getItem('experience_template_type')
                                            },
                                            quantity: 1
                                        }
                                    ];
                                }
                            })(),
                            object: "scheduled_experience_purchase_item",
                            status: "draft",
                            source: "checkout",
                            product: {
                                id: localStorage.getItem("experience_id")
                            },
                            seller: {
                                id: xolaSellerId
                            },
                            arrivalDate: localStorage.getItem("experience_date"),
                            requiresTime: true,
                            arrivalTime: localStorage.getItem("experience_time")
                        }
                    ],
                    lineItems: (() => {
                        if (localStorage.getItem('applied_coupon') !== '' && paymentDiscountType !== 'xola') {
                            return [
                                {
                                    "object": "payment_line_item",
                                    "type": "payment",
                                    "name": "Payment",
                                    "payInFull": true,
                                    "amount": 0,
                                    "payment": {
                                        "method": "cc"
                                    }
                                },
                                {
                                    "object": "payment_line_item",
                                    "code": localStorage.getItem('applied_coupon')
                                }
                            ];
                        } else {
                            return [
                                {
                                    "object": "payment_line_item",
                                    "type": "payment",
                                    "name": "Payment",
                                    "payInFull": true,
                                    "amount": 0,
                                    "payment": {
                                        "method": "cc"
                                    }
                                }
                            ];
                        }
                    })(),
                    paymentReminders: [],
                    splitPayment: {
                        enabled: false
                    },
                    status: "hold",
                    telemetry: {
                        data: []
                    },
                    seller: {
                        id: xolaSellerId
                    },
                    customerTimezoneName: "America/New_York",
                    customerName: nameInput.value.trim(),
                    customerEmail: emailInput.value.trim(),
                    phone: phoneInput.value.trim()
                };

                // Send API request to Xola
                fetch(`${apiBaseUrl}/api/purchases`, {
                    method: 'POST',
                    headers: {
                        'x-seller-id': xolaSellerId,
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(purchaseData)
                })
                .then(response => {
                    if (response.status !== 200 && response.status !== 201) {
                        alert(`Oops! An error has occurred. Book now by calling 415-997-8522`);

                        // Proceed with form UI updates
                        submitBtn.textContent = originalText;
                        submitBtn.disabled = false;

                        throw new Error(`Something went wrong. Please try again later.`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('API Response:', data);
                    
                    // Proceed with form UI updates
                    submitBtn.textContent = originalText;
                    submitBtn.classList.add('disbled');
                    contactFormContainer.style.display = 'none';
                    paymentFormContainer.style.display = 'block';
                    // promoBtnContainer.style.display = 'block';
                    
                    promoBtnContainer.remove();
                    promoCodeMain.remove();
                    

                    // update local storage
                    localStorage.setItem("purchase_id", data.id);
                    localStorage.setItem("client_secret", data.clientSecret);
                    localStorage.setItem("organizer_api_key", data.organizer.apiKey);
                    
                    // go to step 2  
                    document.querySelector('.progress-steps [data-step="2"]').classList.add('active');

                    const stripeKey = '<?php echo $stripe_public_key; ?>';
                    console.log(stripeKey);
                    const stripe = Stripe( stripeKey );
                    let clientSecret = null;

                    // Handle checkbox and button state
                    checkbox.addEventListener('change', () => {
                        submitPayment.classList.toggle('disabled');
                        submitPaymentButtons.classList.toggle('disabled-pay-btns');
                        // submitPayment.disabled = !checkbox.checked;
                        const errorMessage = document.getElementById('error-message');
                        if(checkbox.checked && errorMessage.textContent == 'You must agree to the Terms and Conditions') {
                            errorMessage.textContent = '';
                        }
                        
                    });
                        
                    const termsPopup = document.querySelector('.terms-popup-overlay');
        
                    document.getElementById('terms-link').addEventListener('click', () => {
                        if (termsPopup) {
                            termsPopup.style.display = 'block';
                        }
                    });

                    document.querySelector('.close-terms').addEventListener('click', () => {
                        if (termsPopup) {
                            termsPopup.style.display = 'none';
                        }
                    });

                    if (Array.isArray(data.lineItems)) {
                        for (const item of data.lineItems) {
                            if (
                            item.object === "payment_line_item" &&
                            item.type === "payment" &&
                            item.payment?.paymentIntent?.clientSecret
                            ) {
                            clientSecret = item.payment.paymentIntent.clientSecret;
                            break; // Stop after finding the first one
                            }
                        }
                    }

                    if (!clientSecret) {
                    throw new Error('Failed to retrieve clientSecret');
                    }
                            
                    //const elements = stripe.elements({ clientSecret });
                            
                    // Define fonts for Stripe Elements
                    const elements = stripe.elements({
                        clientSecret,
                        fonts: [
                            {
                                cssSrc: 'https://fonts.googleapis.com/css2?family=Dosis:wght@400;500;600&display=swap',
                            },
                        ],
                    });

                    // Create a PaymentRequest object for Apple Pay/Google Pay
                    const amountInDollars = data.minimumDue;
                    const amountInCents = amountInDollars * 100;

                    const paymentRequest = stripe.paymentRequest({
                        country: 'US', // Adjust based on your needs
                        currency: 'usd', // Adjust based on your needs
                        total: {
                            label: 'Total', // Customize as needed
                            amount: amountInCents, // Amount in cents (e.g., $10.00) - dynamically set this based on your payment
                        },
                        requestPayerName: true
                    });

                    // Create Payment Request Button Element
                    const paymentRequestButton = elements.create('paymentRequestButton', {
                        paymentRequest,
                        style: {
                            paymentRequestButton: {
                                theme: 'dark', // Options: 'dark', 'light', 'light-outline'
                                height: '40px', // Adjust height as needed
                            },
                        },
                    });

                    // Check if Apple Pay/Google Pay is available and mount the button
                    (async () => {
                        const result = await paymentRequest.canMakePayment();
                        console.log('canMakePayment result:', result);
                        if (result) {
                            // Mount the Payment Request Button if Apple Pay/Google Pay is supported
                            paymentRequestButton.mount('#payment-request-button');
                            document.getElementById('payment-request-button').style.display = 'block';
                        } else {
                            // Hide the button container if neither is supported
                            document.getElementById('payment-request-button').style.display = 'none';
                            console.log('can not make payment')
                        }
                    })();

                    // Create individual Stripe elements for card payments
                    const cardNumber = elements.create('cardNumber', {
                        placeholder: 'Card Number',
                        style: {
                            base: {
                                fontFamily: '"Dosis", sans-serif',
                                fontWeight: '400',
                                fontSize: '18px',
                                color: '#000000',
                                '::placeholder': { color: '#999' },
                            },
                        },
                    });
                    const cardExpiry = elements.create('cardExpiry', {
                        placeholder: 'MM/YY',
                        style: {
                            base: {
                                fontFamily: '"Dosis", sans-serif',
                                fontSize: '18px',
                                fontWeight: '400',
                                color: '#000000',
                                '::placeholder': { color: '#999' },
                            },
                        },
                    });
                    const cardCvc = elements.create('cardCvc', {
                        placeholder: '123',
                        style: {
                            base: {
                                fontFamily: '"Dosis", sans-serif',
                                fontSize: '18px',
                                fontWeight: '400',
                                color: '#000000',
                                '::placeholder': { color: '#999' },
                            },
                        },
                    });
                    const postalCode = elements.create('postalCode', {
                        placeholder: '12345',
                        style: {
                            base: {
                                fontFamily: '"Dosis", sans-serif',
                                fontSize: '18px',
                                fontWeight: '400',
                                color: '#000000',
                                '::placeholder': { color: '#999' },
                            },
                        },
                    });

                    // Mount card elements
                    cardNumber.mount('#card-number-element');
                    cardExpiry.mount('#card-expiry-element');
                    cardCvc.mount('#card-cvc-element');
                    postalCode.mount('#postal-code-element');

                    // Handle Payment Request (Apple Pay/Google Pay) events
                    paymentRequest.on('paymentmethod', async (ev) => {
                        // Confirm the PaymentIntent with the payment method from Apple Pay/Google Pay
                        const { error } = await stripe.confirmPayment({
                            clientSecret,
                            confirmParams: {
                                return_url: returnUrl,
                                payment_method: ev.paymentMethod.id,
                            },
                        });

                        if (error) {
                            // Show error to user
                            document.getElementById('error-message').textContent = error.message;
                            ev.complete('fail'); // Notify the wallet of failure
                        } else {
                            ev.complete('success'); // Notify the wallet of success
                            // Optionally, redirect or update UI
                            window.location.href = returnUrl;
                        }
                    });

                    // Handle form submission for card payments
                    form.addEventListener('submit', async (event) => {
                        event.preventDefault();

                        const cardholderName = document.getElementById('cardholder-name').value;
                        if (!cardholderName) {
                            document.getElementById('error-message').textContent = 'Please enter the cardholder’s name';
                            return;
                        }

                        if (!checkbox.checked) {
                            document.getElementById('error-message').textContent = 'You must agree to the Terms and Conditions';
                            return;
                        }

                        // Create a payment method using the individual elements
                        const { paymentMethod, error: pmError } = await stripe.createPaymentMethod({
                            type: 'card',
                            card: cardNumber,
                            billing_details: {
                                name: cardholderName,
                                address: {
                                    country: 'US',
                                    postal_code: document.querySelector('#postal-code-element input').value,
                                },
                            },
                        });

                        if (pmError) {
                            document.getElementById('error-message').textContent = pmError.message;
                            return;
                        }

                        submitPayment.textContent = 'PAYING...';
                        submitPayment.disabled = true;

                        // Confirm the payment using the payment method ID
                        const { error } = await stripe.confirmPayment({
                            clientSecret,
                            confirmParams: {
                                return_url: returnUrl,
                                payment_method: paymentMethod.id,
                            },
                        });

                        if (error) {
                            document.getElementById('error-message').textContent = error.message;
                            submitPayment.textContent = 'PAY NOW';
                            submitPayment.disabled = false;
                        }
                    });

                    console.log(xola_line_item_checkout);

                    // Send begin_checkout event to GA4
                    fetch(endpointURLCheckout, {
                        method: 'POST',
                        body: JSON.stringify({
                            client_id: clientIdCheckout,
                            events: [{
                                name: 'begin_checkout',
                                params: {
                                    currency: 'USD',
                                    value: xola_line_item_checkout.price * xola_line_item_checkout.quantity,
                                    coupon: localStorage.getItem('applied_coupon') || undefined,
                                    items: [xola_line_item_checkout],
                                    engagement_time_msec: 1,
                                    <?php if (str_contains($xola_base_url, 'sandbox')) : ?>
                                    debug_mode: true
                                    <?php endif; ?>
                                }
                            }]
                        })
                    })
                    .then(gaResponse => {
                        if (!gaResponse.ok) {
                            console.error('Begin checkout event failed:', gaResponse.statusText);
                        } else {
                            console.log('Begin checkout event sent successfully');
                        }
                    })
                    .catch(error => {
                        console.error('Error sending begin_checkout:', error);
                    });

                })
            }
            else {
                contactFormContainer.style.display = 'none';
                paymentFormContainer.style.display = 'block';

                document.querySelector('.cardholder-name').style.display = 'none';
                document.querySelector('.cardnumber-div').style.display = 'none';
                document.querySelector('.three-col-main').style.display = 'none';

                // Handle checkbox and button state
                checkbox.addEventListener('change', () => {
                    submitPayment.classList.toggle('disabled');
                    // submitPayment.disabled = !checkbox.checked;
                    const errorMessage = document.getElementById('error-message');
                    if(checkbox.checked && errorMessage.textContent == 'You must agree to the Terms and Conditions') {
                        errorMessage.textContent = '';
                    }
                    
                });

                const termsPopup = document.querySelector('.terms-popup-overlay');
        
                document.getElementById('terms-link').addEventListener('click', () => {
                    if (termsPopup) {
                        termsPopup.style.display = 'block';
                    }
                });

                document.querySelector('.close-terms').addEventListener('click', () => {
                    if (termsPopup) {
                        termsPopup.style.display = 'none';
                    }
                });

                console.log(xola_line_item_checkout);

                // Send begin_checkout event to GA4
                fetch(endpointURLCheckout, {
                    method: 'POST',
                    body: JSON.stringify({
                        client_id: clientIdCheckout,
                        events: [{
                            name: 'begin_checkout',
                            params: {
                                currency: 'USD',
                                value: xola_line_item_checkout.price * xola_line_item_checkout.quantity,
                                coupon: localStorage.getItem('applied_coupon') || undefined,
                                items: [xola_line_item_checkout],
                                engagement_time_msec: 1,
                                <?php if (str_contains($xola_base_url, 'sandbox')) : ?>
                                debug_mode: true
                                <?php endif; ?>
                            }
                        }]
                    })
                })
                .then(gaResponse => {
                    if (!gaResponse.ok) {
                        console.error('Begin checkout event failed:', gaResponse.statusText);
                    } else {
                        console.log('Begin checkout event sent successfully');
                    }
                })
                .catch(error => {
                    console.error('Error sending begin_checkout:', error);
                });
                
                form.addEventListener('submit', function(event) {
                    event.preventDefault();

                    if (!checkbox.checked) {
                        document.getElementById('error-message').textContent = 'You must agree to the Terms and Conditions';
                        return;
                    }

                    submitPayment.textContent = 'PAYING...';
                    submitPayment.disabled = true;

                    const commitData = {
                        amount: 0,
                        balance: 0,
                        currency: "USD",
                        notes: [],
                        items: [
                            {
                                quantity: 1,
                                amount: 0,
                                privacy: "private",
                                guests: [],
                                form: {
                                    fields: [],
                                    organizerOnly: false
                                },
                                lineItems: (() => {
                                    if (localStorage.getItem('applied_coupon') !== '' && paymentDiscountType === 'xola') {
                                        return [
                                            {
                                                template: {
                                                    id: localStorage.getItem('experience_template_id'),
                                                    code: localStorage.getItem('experience_template_code'),
                                                    type: localStorage.getItem('experience_template_type')
                                                },
                                                quantity: 1
                                            },
                                            {
                                                object: 'coupon_line_item',
                                                code: localStorage.getItem('applied_coupon')
                                            }
                                        ];
                                    } else {
                                        return [
                                            {
                                                template: {
                                                    id: localStorage.getItem('experience_template_id'),
                                                    code: localStorage.getItem('experience_template_code'),
                                                    type: localStorage.getItem('experience_template_type')
                                                },
                                                quantity: 1
                                            }
                                        ];
                                    }
                                })(),
                                object: "scheduled_experience_purchase_item",
                                status: "draft",
                                source: "checkout",
                                product: {
                                    id: localStorage.getItem("experience_id")
                                },
                                seller: {
                                    id: xolaSellerId
                                },
                                arrivalDate: localStorage.getItem("experience_date"),
                                requiresTime: true,
                                arrivalTime: localStorage.getItem("experience_time")
                            }
                        ],
                        ...(paymentDiscountType !== 'xola' && {
                            lineItems: [
                                {
                                    object: "payment_line_item",
                                    code: localStorage.getItem('applied_coupon')
                                }
                            ]
                        }),
                        paymentReminders: [],
                        splitPayment: {
                            enabled: false
                        },
                        status: "committed",
                        telemetry: {
                            data: []
                        },
                        seller: {
                            id: xolaSellerId
                        },
                        customerTimezoneName: "America/New_York",
                        customerName: nameInput.value.trim(),
                        customerEmail: emailInput.value.trim(),
                        phone: phoneInput.value.trim()
                    };

                    // Send API request to Xola
                    fetch(`${apiBaseUrl}/api/purchases`, {
                        method: 'POST',
                        headers: {
                            'x-seller-id': xolaSellerId,
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(commitData)
                    })
                    .then(response => {
                        if (response.status !== 200 && response.status !== 201) {
                            alert(`Oops! An error has occurred. Book now by calling 415-997-8522`);

                            // Proceed with form UI updates
                            submitBtn.textContent = originalText;
                            submitBtn.classList.remove('disbled');

                            throw new Error(`Something went wrong. Please try again later.`);
                        }
                        return response.json();
                    })
                    .then(data => {

                        console.log(data);
                        localStorage.setItem("purchase_id", data.id);
                        localStorage.setItem("organizer_api_key", data.organizer.apiKey);
                        localStorage.setItem("auto_commit", 'yes');
                        const returnUrlAuto = returnUrl + '&redirect_status=succeeded';

                        setTimeout(function(){
                            window.location.href = returnUrlAuto; // Redirect directly
                            return;
                        }, 1500); 
                        
                    });
                });
            }
        }
    });


    // Validation helper functions
    function isValidEmail(email) {
        const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        return emailRegex.test(email);
    }

    function isValidPhone(phone) {
        const phoneRegex = /^[\d\s\-\(\)]+$/;
        return phoneRegex.test(phone) && phone.replace(/\D/g, '').length >= 10;
    }

    function isValidName(name) {
        return name.split(' ').length >= 2 && name.length >= 3;
    }

    // Phone number formatting
    const phoneInput = document.getElementById('phone');
    phoneInput.addEventListener('input', function (e) {
        let value = e.target.value.replace(/\D/g, '');
        let formattedValue = '';

        if (value.length > 0) {
            if (value.length <= 3) {
                formattedValue = value;
            } else if (value.length <= 6) {
                formattedValue = value.slice(0, 3) + ' - ' + value.slice(3);
            } else {
                formattedValue = value.slice(0, 3) + ' - ' + value.slice(3, 6) + ' - ' + value.slice(6, 10);
            }
        }

        e.target.value = formattedValue;
    });
	
	// Promo code functionality
    const promoBtn = document.querySelector('.promo-btn');
    const promoCodeForm = document.querySelector('.promo-code-main');
    promoBtn.addEventListener('click', function () {
        if (promoCodeForm) {  
            const currentPromoDisplay = window.getComputedStyle(promoCodeForm).display;
            
            // Toggle between block and none
            promoCodeForm.style.display = currentPromoDisplay === 'block' ? 'none' : 'block';
        }
    });

	const promoForm = document.getElementById('promocode');
	promoForm.addEventListener('submit', async function(event) {
        event.preventDefault(); // Prevent default form submission

        const codeInput = document.getElementById('promo').value.trim();
        const purchaseId = localStorage.getItem("purchase_id");
        const clientSecret = localStorage.getItem("client_secret");
        const actualPrice = localStorage.getItem("experience_price");
        const basicPrice = localStorage.getItem("experience_price_basic");
		const promoApplied = document.querySelector('.promo-btn-applied');
		const promoAppliedCode = document.querySelector('.promo-btn-applied p');
    
        // Simulate form submission
        const promoSubmitBtn = promoForm.querySelector('.promo-apply');
        const originalText = promoSubmitBtn.textContent;

        promoSubmitBtn.textContent = 'APPLYING...';
        promoSubmitBtn.disabled = true;
		promoApplied.style.display = 'none';
		promoAppliedCode.innerHTML = '';

        // Check if the code input is not empty
        if (codeInput) {
			
			const originalPrice = localStorage.getItem("experience_price");
			const originalPriceBasic = localStorage.getItem("experience_price_basic");
            const taxFee = parseInt(originalPrice) - parseInt(originalPriceBasic);
            const taxFeePercentage = (taxFee / parseInt(originalPriceBasic)) * 100;
            const apiBaseUrl = '<?php echo $xola_base_url; ?>';
            const xolaSellerId = '<?php echo $xola_seller_id; ?>';
            const xolaApiVersion = '<?php echo $xola_api_version; ?>';
			
			// Fetch request to Xola API
			fetch(`${apiBaseUrl}/api/codes?seller=${xolaSellerId}&code=${codeInput}`, {
			  method: 'GET',
			  headers: {
				'Accept': 'application/json',
			  }
			})
			  .then(response => {
				if (!response.ok) {
				  throw new Error('Network response was not ok');
				}
				return response.json();
			  })
			  .then(data => {

                console.log('taxFee: ' + taxFee);
                console.log('taxFeePercentage: ' + taxFeePercentage);
				
				if(data.data[0]){
					const discountType = data.data[0]?.coupon.source;
					let newPrice;
                    let taxFeeAmount;

                    promoSubmitBtn.textContent = originalText;
					promoSubmitBtn.disabled = false;

                    localStorage.setItem("discount_type", discountType);

					if(discountType == 'xola') {
				
						const promotion = data.data[0]?.coupon.promotions[0];
						if (!promotion) {
							alert('The promo code you entered is invalid.');
							throw new Error('No valid promotion found');
						}

						if (promotion.type === 'percent_discount') {
							const caption = promotion.caption;
							const percentMatch = caption.match(/(\d+)%/);
							if (!percentMatch) {
							throw new Error('Could not parse discount percentage');
							}
							const discountPercent = parseFloat(percentMatch[1]);
							const discountMultiplier = 1 - discountPercent / 100;
							newPrice = (originalPrice * discountMultiplier);
                            if(newPrice > 0) {
                                newPrice = newPrice.toFixed(2);
                            }

							const priceElement = document.querySelector('.price');
							priceElement.innerHTML = '<span style="text-decoration: line-through; color: #999; margin-right:10px;">$' + originalPrice + '</span><span style="color: #ff0000">$' + newPrice + '</span>';

							localStorage.setItem("experience_price_discounted", newPrice);
							localStorage.setItem("applied_coupon", codeInput);

							promoApplied.style.display = 'block';
							promoAppliedCode.innerHTML = `<p>Promo code applied: <span>${codeInput}</span></p>`;
						} else if (promotion.type === 'absolute_discount_per_purchase') {
							const discountValue = promotion.value;
							newPrice = originalPriceBasic - discountValue;
							if (newPrice < 0) { newPrice = 0 }
                            else {
                                taxFeeAmount = newPrice * (taxFeePercentage / 100);
                                newPrice = newPrice + taxFeeAmount;
                                if(newPrice > 0) {
                                    newPrice = newPrice.toFixed(2);
                                }
                            }

							const priceElement = document.querySelector('.price');
							priceElement.innerHTML = '<span style="text-decoration: line-through; color: #999; margin-right:10px;">$' + originalPrice + '</span><span style="color: #ff0000">$' + newPrice + '</span>';

							localStorage.setItem("experience_price_discounted", newPrice);
							localStorage.setItem("applied_coupon", codeInput);

							promoApplied.style.display = 'block';
							promoAppliedCode.innerHTML = `<p>Promo code applied: <span>${codeInput}</span></p>`;
						}
					} else if(discountType == 'gift') {
						const discountValue = data.data[0]?.coupon.balance;
						console.log('gift certificate: ' + discountValue);

                        if(discountValue == 0) {
                            alert('The gift certificate balance is insufficient');
                            return;
                        }

                        newPrice = originalPrice - discountValue;
                        if (newPrice < 0) { newPrice = 0 }

                        if(newPrice > 0) {
                            newPrice = newPrice.toFixed(2);
                        }

                        const priceElement = document.querySelector('.price');
                        priceElement.innerHTML = '<span style="text-decoration: line-through; color: #999; margin-right:10px;">$' + originalPrice + '</span><span style="color: #ff0000">$' + newPrice + '</span>';

                        localStorage.setItem("experience_price_discounted", newPrice);
                        localStorage.setItem("applied_coupon", codeInput);

                        promoApplied.style.display = 'block';
                        promoAppliedCode.innerHTML = `<p>Gift card applied: <span>${codeInput}</span></p>`;
					}
					else if(discountType == 'store_credit') {
						const discountValue = data.data[0]?.coupon.balance;
						console.log('store credit: ' + discountValue);

                        if(discountValue == 0) {
                            alert('The store credit balance is insufficient');
                            return;
                        }

                        newPrice = originalPrice - discountValue;
                        if (newPrice < 0) { newPrice = 0 }

                        if(newPrice > 0) {
                            newPrice = newPrice.toFixed(2);
                        }

                        const priceElement = document.querySelector('.price');
                        priceElement.innerHTML = '<span style="text-decoration: line-through; color: #999; margin-right:10px;">$' + originalPrice + '</span><span style="color: #ff0000">$' + newPrice + '</span>';

                        localStorage.setItem("experience_price_discounted", newPrice);
                        localStorage.setItem("applied_coupon", codeInput);

                        promoApplied.style.display = 'block';
                        promoAppliedCode.innerHTML = `<p>Store Credit applied: <span>${codeInput}</span></p>`;
					}
					
				} else {
                    alert('Please enter a valid code.');
                    promoSubmitBtn.textContent = originalText;
					promoSubmitBtn.disabled = false;
				    throw new Error('Unsupported discount type');
				}
				
				
			  })
			  .catch(error => {
				console.error('Error fetching or processing coupon data:', error);
			  });
			
        } else {
            alert('Please enter a valid code.');
        }
    });
}

// Execute when DOM is loaded
document.addEventListener('DOMContentLoaded', fetchAndUpdateExperience);


</script>

<?php get_footer(); ?>