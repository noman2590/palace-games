<?php
/*
* Template Name: Thank You
*/

$xola_base_url = get_field('api_mode', 'option');
$xola_seller_id = get_field('seller_id', 'option');
$xola_api_version = get_field('api_version', 'option');

get_header();
?>

<main class="main-content">
	<section class="booking-progress">
		<?php if (isset($_GET['redirect_status']) && $_GET['redirect_status'] == 'succeeded') { ?>
			<h2>PAYMENT SUCCESSFUL!</h2>
		<?php } else { ?>
			<h2>PAYMENT FAILED!</h2>
		<?php } ?>
		<div class="progress-steps">
			<div class="step active">
				<span class="step-number">1</span>
			</div>
			<div class="step-connector"></div>
			<div class="step active">
				<span class="step-number">2</span>
			</div>
			<div class="step-connector"></div>
			<div class="step active check-img">
				<svg class="step-number span2" width="17" height="15" viewBox="0 0 17 15" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M6.23425 14.9518C5.9468 14.9518 5.6774 14.8441 5.47976 14.6465L0.773161 9.79616C0.324058 9.38301 0.306126 8.68241 0.737198 8.23331C1.15034 7.78421 1.85094 7.76627 2.30004 8.19735L5.74916 10.6584C5.94677 10.8381 6.25215 10.8021 6.4138 10.5866L14.5875 0.490761C14.9467 0.00569746 15.6473 -0.102055 16.1324 0.27523C16.6174 0.63448 16.7252 1.33508 16.3479 1.82014L7.11436 14.5028C6.91675 14.7543 6.62929 14.916 6.3239 14.934C6.28807 14.9519 6.27009 14.9518 6.23425 14.9518Z" fill="black" />
				</svg>
			</div>
		</div>
	</section>

	<!-- Booking Content -->
	<section class="booking-content booking-done-content" style="display:none">
		<?php if (isset($_GET['redirect_status']) && $_GET['redirect_status'] == 'succeeded') { ?>
			<div class="headi-main-div">
				<h3>YOUR BOOKING IS CONFIRMED!</h3>
				<p>Share your booking with your team to get everyone prepared for the escape of their life.</p>
				<p>Want to add the <a href="/game-room/">Game Room</a> to your escape experience?
					<br>Give us a call at 415-997-8522!
				</p>
			</div>
			<div class="booking-container-3rd-step">

				<!-- Room Details -->
				<div class="room-detail-main">
					<div class="room-details">
						<div class="room-image">
							<img src="" alt="The Edison Escape Room" />
						</div>

						<div class="room-info">
							<div class="detail-col">
								<h3 class="room-title"></h3>
								<span class="detail-label">
									<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
										<g clip-path="url(#clip0_1139_1809)">
											<path d="M8 0C6.40935 0.00211004 4.88445 0.634929 3.75969 1.75969C2.63493 2.88445 2.00211 4.40935 2 6C2 10.3075 7.59 15.7025 7.8275 15.93C7.8737 15.9749 7.93558 16 8 16C8.06442 16 8.1263 15.9749 8.1725 15.93C8.41 15.7025 14 10.3075 14 6C13.9979 4.40935 13.3651 2.88445 12.2403 1.75969C11.1155 0.634929 9.59065 0.00211004 8 0ZM8 8.75C7.4561 8.75 6.92442 8.58871 6.47218 8.28654C6.01995 7.98437 5.66747 7.55488 5.45933 7.05238C5.25119 6.54988 5.19673 5.99695 5.30284 5.4635C5.40895 4.93005 5.67086 4.44005 6.05546 4.05546C6.44005 3.67086 6.93005 3.40895 7.4635 3.30284C7.99695 3.19673 8.54988 3.25119 9.05238 3.45933C9.55488 3.66747 9.98437 4.01995 10.2865 4.47218C10.5887 4.92442 10.75 5.4561 10.75 6C10.7496 6.72921 10.4597 7.42843 9.94406 7.94406C9.42843 8.45969 8.72921 8.74956 8 8.75Z" fill="black" />
										</g>
										<defs>
											<clipPath id="clip0_1139_1809">
												<rect width="16" height="16" fill="white" />
											</clipPath>
										</defs>
									</svg>
									Palace of Fine Arts
								</span>
							</div>

							<div class="booking-details">
								<div class="detail-row">
									<span class="date"></span>
									<span class="time"></span>
								</div>

								<div class="detail-row discount-main">
									<span class="main-price"></span>
									<span class="discount-price"></span>
								</div>
							</div>

							<div class="promo-btn-applied" style="display:none;">
								<p> Promo code applied: <span></span></p>
							</div>
						</div>
					</div>

					<div class="continue-btn-main share-button">
						<button type="submit" class="continue-btn" onclick="handleShare()">SHARE
							<svg style="margin-left:10px;" width="24" height="26"
								viewBox="0 0 24 26" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path
									d="M19.0337 16.7105C18.3473 16.7122 17.6709 16.8726 17.0593 17.1788C16.4476 17.4851 15.9178 17.9285 15.5127 18.4733L8.59171 14.9889C8.89165 14.0642 8.84591 13.0646 8.46271 12.1701L15.7037 7.88435C16.3741 8.64703 17.2959 9.15357 18.3079 9.31529C19.3198 9.47701 20.3574 9.2836 21.2389 8.76893C22.1204 8.25425 22.7897 7.45111 23.1296 6.50011C23.4695 5.54911 23.4583 4.51087 23.0981 3.56716C22.7378 2.62345 22.0513 1.8344 21.1589 1.33818C20.2665 0.841955 19.2251 0.67017 18.2168 0.852902C17.2086 1.03563 16.2978 1.56124 15.644 2.33769C14.9902 3.11414 14.6351 4.09196 14.6407 5.09995C14.6437 5.63164 14.7475 6.15812 14.9467 6.65241L7.68171 10.9509C7.08161 10.2774 6.28304 9.80429 5.39695 9.59739C4.51085 9.3905 3.58122 9.46007 2.73718 9.79643C1.89314 10.1328 1.1766 10.7193 0.687089 11.4744C0.197581 12.2294 -0.0405908 13.1157 0.00565824 14.01C0.0519073 14.9042 0.380281 15.7622 0.945165 16.4645C1.51005 17.1669 2.2834 17.6789 3.15779 17.9294C4.03218 18.1798 4.96419 18.1563 5.82437 17.8621C6.68455 17.5679 7.43019 17.0176 7.95771 16.2877L14.8577 19.7613C14.7213 20.1707 14.6488 20.598 14.6427 21.0287C14.6427 21.8828 14.9003 22.7177 15.383 23.4278C15.8656 24.138 16.5516 24.6914 17.3542 25.0182C18.1568 25.345 19.0399 25.4305 19.8919 25.2638C20.7439 25.0971 21.5265 24.6857 22.1407 24.0817C22.7549 23.4777 23.1731 22.7082 23.3424 21.8705C23.5118 21.0328 23.4247 20.1645 23.0921 19.3755C22.7595 18.5865 22.1964 17.9121 21.474 17.4377C20.7517 16.9634 19.9024 16.7103 19.0337 16.7105Z"
									fill="white" />
							</svg>
						</button>
					</div>

					<div class="continue-btn-main promo-btn-main add-to-calendar">
						<button type="submit" class="continue-btn promo-apply" onclick="addToCalendar()">ADD TO CALENDAR
							<svg style="margin-left:10px;" width="24" height="26"
								viewBox="0 0 24 26" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path
									d="M1.11231 7.9816H22.1475C22.404 7.9816 22.6484 7.87593 22.8244 7.68973C23.0003 7.50353 23.0915 7.2531 23.0771 6.99708L23.0655 6.75548C22.9142 4.31071 20.8707 2.39567 18.4124 2.39567H17.2161V1.46468C17.2161 0.950774 16.799 0.533691 16.2851 0.533691C15.7712 0.533691 15.3541 0.950774 15.3541 1.46468V2.39567H7.9062V1.46468C7.9062 0.950774 7.48912 0.533691 6.97521 0.533691C6.46131 0.533691 6.04422 0.950774 6.04422 1.46468V2.39567H4.8479C2.38963 2.39567 0.345644 4.31118 0.194359 6.75735L0.182721 6.99754C0.167826 7.2531 0.259528 7.50353 0.435019 7.6902C0.61051 7.87686 0.856291 7.9816 1.11231 7.9816Z"
									fill="white" />
								<path
									d="M23.2224 10.7515C23.2103 10.2464 22.7969 9.84375 22.2919 9.84375H0.967579C0.462518 9.84375 0.0496249 10.2464 0.0365911 10.7515C-0.0467323 14.0867 0.0123855 17.4104 0.212548 20.6311C0.357782 22.9679 2.22953 24.8392 4.56538 24.9844C6.90961 25.1315 9.26967 25.2051 11.6297 25.2051C13.9893 25.2051 16.3503 25.1315 18.6931 24.9839C21.0299 24.8387 22.9012 22.967 23.0469 20.6306C23.2471 17.4104 23.3062 14.0863 23.2224 10.7515ZM16.2847 15.4297C15.5133 15.4297 14.8882 14.8045 14.8882 14.0332C14.8882 13.2619 15.5133 12.6367 16.2847 12.6367C17.056 12.6367 17.6811 13.2619 17.6811 14.0332C17.6811 14.8045 17.056 15.4297 16.2847 15.4297ZM17.6811 18.6881C17.6811 19.4595 17.056 20.0846 16.2847 20.0846C15.5133 20.0846 14.8882 19.4595 14.8882 18.6881C14.8882 17.9168 15.5133 17.2917 16.2847 17.2917C17.056 17.2917 17.6811 17.9168 17.6811 18.6881ZM6.97478 17.2917C7.7461 17.2917 8.37126 17.9168 8.37126 18.6881C8.37126 19.4595 7.7461 20.0846 6.97478 20.0846C6.20346 20.0846 5.5783 19.4595 5.5783 18.6881C5.5783 17.9168 6.20346 17.2917 6.97478 17.2917ZM5.5783 14.0332C5.5783 13.2619 6.20346 12.6367 6.97478 12.6367C7.7461 12.6367 8.37126 13.2619 8.37126 14.0332C8.37126 14.8045 7.7461 15.4297 6.97478 15.4297C6.20346 15.4297 5.5783 14.8045 5.5783 14.0332ZM10.2332 18.6881C10.2332 17.9168 10.8584 17.2917 11.6297 17.2917C12.401 17.2917 13.0262 17.9168 13.0262 18.6881C13.0262 19.4595 12.401 20.0846 11.6297 20.0846C10.8584 20.0846 10.2332 19.4595 10.2332 18.6881ZM11.6297 15.4297C10.8584 15.4297 10.2332 14.8045 10.2332 14.0332C10.2332 13.2619 10.8584 12.6367 11.6297 12.6367C12.401 12.6367 13.0262 13.2619 13.0262 14.0332C13.0262 14.8045 12.401 15.4297 11.6297 15.4297Z"
									fill="white" />
							</svg>
						</button>
					</div>
				</div>
			</div>
			<p class="disclaimer">
				Each room reservation accommodates a maximum of 8 players. Recommended minimum of 4 players.
				<br>Players under 18 MUST be accompanied by an adult chaperone. Questions? Call us at 415-997-8522.
			</p>
		<?php } else { ?>
			<div class="headi-main-div">
				<h3>YOUR BOOKING HAS FAILED!</h3>
				<p>Your payment was unsuccessful. Please contact us at 415-997-8522 to resolve the issue!</p>
			</div>
		<?php } ?>
	</section>
</main>

<script>
	document.addEventListener('DOMContentLoaded', function() {
		const bookingContent = document.querySelector('.booking-done-content');
		const roomImage = document.querySelector('.room-image img');
		const roomTitle = document.querySelector('.room-title');
		const roomDate = document.querySelector('.detail-row .date');
		const roomTime = document.querySelector('.detail-row .time');
		const discountMain = document.querySelector('.discount-main');
		const mainPrice = document.querySelector('.main-price');
		const discountPrice = document.querySelector('.discount-price');
		const discountAllowed = document.querySelector('.promo-btn-applied');

		// Get query parameters
		const urlParams = new URLSearchParams(window.location.search);
		const roomImageSrc = urlParams.get('roomImageSrc');
		const roomTimeRaw = urlParams.get('roomTimeRaw');
		const experienceDate = urlParams.get('experienceDate');
		const experienceName = urlParams.get('experienceName');
		const appliedCoupon = urlParams.get('appliedCoupon');
		const experienceActual = urlParams.get('experienceActual');
		const experienceDiscounted = urlParams.get('experienceDiscounted');
		const discountType = urlParams.get('discountType');
		const redirectStatus = urlParams.get('redirect_status');

		// Check if redirect_status is 'succeeded'
		if (redirectStatus === 'succeeded') {

			//roomTitle.innerHTML = '';
			let discountTypeText;
			if (discountType == 'xola') {
				discountTypeText = 'Promo Code Applied';
			} else if (discountType == 'store_credit') {
				discountTypeText = 'Store Credit Applied';
			} else if (discountType == 'gift') {
				discountTypeText = 'Gift card applied';
			}

			if (roomImageSrc) {
				roomImage.src = roomImageSrc;
			}

			if (experienceDate) {
				roomDate.textContent = formatDate(experienceDate);
			}

			if (roomTimeRaw) {
				roomTime.textContent = formatTime(roomTimeRaw);
			}

			if (experienceName) {
				roomTitle.innerHTML = experienceName + '<br> Escape Room';
			}

			mainPrice.textContent = `$${experienceActual}`;;

			if (appliedCoupon) {
				discountMain.classList.add('is-discounted');
				discountPrice.textContent = `$${experienceDiscounted}`;
				discountAllowed.style.display = 'block';
				discountAllowed.querySelector('p').innerHTML = `${discountTypeText}: <span>${appliedCoupon}</span>`;
			} else {
				discountPrice.remove();
			}

			if (roomImageSrc && experienceDate && roomTimeRaw && experienceName) {
				bookingContent.style.display = 'block';
			}

			// Get purchase ID and API key from localStorage
			const purchaseId = localStorage.getItem('purchase_id');
			const apiKey = localStorage.getItem('organizer_api_key');
			const apiBaseUrl = '<?php echo $xola_base_url; ?>';
			const xolaApiVersion = '<?php echo $xola_api_version; ?>';

			console.log(purchaseId);
			console.log(apiKey);

			// Check if we have required data
			if (!purchaseId || !apiKey) {
				console.error('Missing purchaseId or x-api-key in localStorage');
				return;
			}

			// GA4 setup (same as previous events)
			const measurementId = 'G-9VMGDDHHYN';
			const apiSecret = 'CWXZ0yzFQGyXgE1MudLkNQ';
			const endpointURL = `https://www.google-analytics.com/mp/collect?measurement_id=${measurementId}&api_secret=${apiSecret}`;
			const clientId = localStorage.getItem('ga_client_id') || crypto.randomUUID();
			localStorage.setItem('ga_client_id', clientId);

			// Map item for GA4 purchase event (with conditional price based on coupon)
			const xola_line_item = {
				item_id: localStorage.getItem('experience_id') || 'game123',
				item_name: localStorage.getItem('experience_name'), // Or pull from localStorage/API if dynamic
				price: (localStorage.getItem('applied_coupon') && localStorage.getItem('applied_coupon') !== '' ?
					parseFloat(localStorage.getItem('experience_price_discounted')) || 0.0 :
					parseFloat(localStorage.getItem('experience_price')) || 0.0), // Convert to micro-units
				quantity: 1
			};

			console.log(xola_line_item);


			//session Custom designation generation
			const getGA4SessionParams = () => {
				// Get GA4's own session_id from the cookie
				const getGASessionId = () => {
					const gaCookie = document.cookie.split('; ')
						.find(row => row.startsWith('_ga_'));

					if (gaCookie) {
						const parts = gaCookie.split('.');
						// Format: GS1.1.session_id.timestamp.hit_count
						return parts[2] || null;
					}
					return null;
				};

				// Check sessionStorage first
				const storedSource = sessionStorage.getItem('session_source');
				const sessionId = getGASessionId();

				if (storedSource) {
					return {
						session_id: sessionId,
						session_source: storedSource,
						session_medium: sessionStorage.getItem('session_medium') || '(not set)',
						session_campaign: sessionStorage.getItem('session_campaign') || '(not set)'
					};
				}

				// Fallback: capture from URL parameters or referrer
				const urlParams = new URLSearchParams(window.location.search);
				const referrer = document.referrer;

				// Better referrer parsing
				let source = 'direct';
				let medium = 'none';

				if (urlParams.get('utm_source')) {
					source = urlParams.get('utm_source');
					medium = urlParams.get('utm_medium') || 'organic';
				} else if (referrer && referrer !== '') {
					try {
						const referrerUrl = new URL(referrer);
						const referrerHostname = referrerUrl.hostname;

						// Don't count your own domain as referral
						if (referrerHostname !== window.location.hostname) {
							source = referrerHostname;
							medium = 'referral';
						}
					} catch (e) {
						console.error('Error parsing referrer:', e);
					}
				}

				return {
					session_id: sessionId,
					session_source: source,
					session_medium: medium,
					session_campaign: urlParams.get('utm_campaign') || '(not set)'
				};
			};

			// Improved session capture - wrap in DOMContentLoaded or run after GA loads
			(function captureSessionData() {
				// Wait for GA to initialize
				const waitForGA = setInterval(() => {
					if (typeof gtag !== 'undefined' || window.dataLayer) {
						clearInterval(waitForGA);

						if (!sessionStorage.getItem('session_source')) {
							const urlParams = new URLSearchParams(window.location.search);
							const referrer = document.referrer;

							let source = 'direct';
							let medium = 'none';

							if (urlParams.get('utm_source')) {
								source = urlParams.get('utm_source');
								medium = urlParams.get('utm_medium') || 'organic';
							} else if (referrer && referrer !== '') {
								try {
									const referrerUrl = new URL(referrer);
									if (referrerUrl.hostname !== window.location.hostname) {
										source = referrerUrl.hostname;
										medium = 'referral';
									}
								} catch (e) {}
							}

							sessionStorage.setItem('session_source', source);
							sessionStorage.setItem('session_medium', medium);
							sessionStorage.setItem('session_campaign', urlParams.get('utm_campaign') || '(not set)');
							sessionStorage.setItem('session_timestamp', Date.now().toString());
						}
					}
				}, 100);


			})();

			// In your purchase event:
			const sessionParams = getGA4SessionParams();

			function getClientId() {
				const gaCookie = document.cookie
					.split("; ")
					.find(row => row.startsWith("_ga="));

				if (!gaCookie) return null;

				// _ga cookie format: GA1.2.123456789.987654321
				const parts = gaCookie.split(".");
				const clientId = parts[2] + "." + parts[3];
				return clientId;
			}

			console.log(getClientId());

			fetch(endpointURL, {
				method: 'POST',
				body: JSON.stringify({
					client_id: clientId,
					events: [{
						name: 'session_start',
						params: {
							session_id: sessionParams.session_id,
							engagement_time_msec: 100,
							source: sessionParams.session_source, // These set session attribution
							medium: sessionParams.session_medium,
							campaign: sessionParams.session_campaign
							<?php if (str_contains($xola_base_url, 'sandbox')) : ?>
								debug_mode: true
							<?php endif; ?>
						}
					}]
				})
			});
			// Send purchase event to GA4 (before optional PATCH)

			fetch(endpointURL, {
					method: 'POST',
					body: JSON.stringify({
						client_id: clientId,
						events: [{
							name: 'purchase',
							params: {
								transaction_id: purchaseId, // Required: Unique purchase ID
								affiliation: 'Palace Games',
								value: xola_line_item.price * xola_line_item.quantity,
								currency: 'USD', // Required
								coupon: localStorage.getItem('applied_coupon') || undefined,
								items: [xola_line_item],

								session_id: sessionParams.session_id, // optional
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
						console.error('Purchase event failed:', gaResponse.statusText);
					} else {
						console.log('Purchase event sent successfully');
					}
				})
				.catch(error => {
					console.error('Error sending purchase:', error);
				});

			// Check if we have required data
			if (localStorage.getItem('auto_commit') == 'yes') {
				console.error('Purchase is already commited to Xola.');
				return;
			}

			// Check if this purchase ID has already been processed
			const processedPurchases = JSON.parse(localStorage.getItem('processedPurchases') || '[]');
			if (processedPurchases.includes(purchaseId)) {
				console.log('Purchase ID already processed:', purchaseId);
				return;
			}

			// Make PATCH request
			fetch(`${apiBaseUrl}/api/purchases/${purchaseId}`, {
					method: 'PATCH',
					headers: {
						'x-api-key': apiKey,
						'x-api-version': xolaApiVersion,
						'Content-Type': 'application/json'
					},
					body: JSON.stringify({
						status: 'committed'
					})
				})
				.then(response => {
					if (!response.ok) {
						throw new Error(`HTTP error! status: ${response.status}`);
					}
					return response.json();
				})
				.then(data => {
					console.log('PATCH request successful:', data);
					// Mark this purchase ID as processed
					processedPurchases.push(purchaseId);
					localStorage.setItem('processedPurchases', JSON.stringify(processedPurchases));
				})
				.catch(error => {
					console.error('Error in PATCH request:', error);
				});
		} else {
			bookingContent.style.display = 'block';
		}
	});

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

	function addToCalendar() {
		// Get query parameters
		const urlParams = new URLSearchParams(window.location.search);
		const time = urlParams.get('roomTimeRaw');
		const date = urlParams.get('experienceDate');
		const title = urlParams.get('experienceName') + ' ESCAPE ROOM';

		const location = "Palace Games, 3362 Palace Dr, San Francisco, CA 94123, USA";
		const description = "We are located inside the Palace of Fine Arts.\n\nPlease go to the Palace Games entrance on Palace Drive, located at 3362 Palace Drive (see attached map image). This is a set of large green doors with a Palace Games sign. When your full group has arrived, please call 415-997-8522 x 1 so we know to let you in. This is the preferred entrance at all times.\n\nFor more info, check out our Arrival Information (https://palace-games.com/arrival-information/) and Map & Directions (https://palace-games.com/map-directions/).";

		// Format date (YYYY-MM-DD to YYYYMMDD)
		const formattedDate = date.replace(/-/g, "");

		// Parse time (HHMM to HHMMSS)
		const hours = time.slice(0, 2);
		const minutes = time.slice(2, 4);
		const formattedStartTime = `${hours}${minutes}00`;

		// Assume 1-hour duration for end time
		let endHours = parseInt(hours) + 1;
		let endDate = formattedDate;
		if (endHours >= 24) {
			endHours -= 24;
			// Adjust end date if crossing midnight
			const dateObj = new Date(`${date}T00:00:00`);
			dateObj.setDate(dateObj.getDate() + 1);
			endDate = dateObj.toISOString().slice(0, 10).replace(/-/g, "");
		}
		const formattedEndTime = `${String(endHours).padStart(2, "0")}${minutes}00`;

		const userTimeZone = Intl.DateTimeFormat().resolvedOptions().timeZone;

		// Google Calendar URL 
		const googleCalendarUrl = `https://www.google.com/calendar/render?action=TEMPLATE&text=${encodeURIComponent(title)}&dates=${formattedDate}T${formattedStartTime}/${endDate}T${formattedEndTime}&ctz=${encodeURIComponent(userTimeZone)}&location=${encodeURIComponent(location)}&details=${encodeURIComponent(description)}`;

		// Open URL in new tab
		window.open(googleCalendarUrl, "_blank");
	}


	function handleShare() {
		const urlParams = new URLSearchParams(window.location.search);
		const roomImageSrc = urlParams.get('roomImageSrc');
		const roomTimeRaw = urlParams.get('roomTimeRaw');
		const experienceDate = urlParams.get('experienceDate');
		const experienceName = urlParams.get('experienceName');
		const appliedCoupon = urlParams.get('appliedCoupon');
		const experienceActual = urlParams.get('experienceActual');
		const experienceDiscounted = urlParams.get('experienceDiscounted');
		const discountType = urlParams.get('discountType');

		const title = "We're going to Palace Games!";
		const shareUrlParams = new URLSearchParams({
			roomImageSrc: roomImageSrc || '',
			roomTimeRaw: roomTimeRaw || '',
			experienceDate: experienceDate || '',
			experienceName: experienceName || '',
			appliedCoupon: appliedCoupon || '',
			experienceActual: experienceActual || '',
			experienceDiscounted: experienceDiscounted || '',
			discountType: discountType || '',
		});
		const shareUrl = `https://palstaging.wpengine.com/booking-details/?${shareUrlParams.toString()}`;
		const shareMessage = `${title} ${shareUrl}`;

		// mobile detection
		const isMobile = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);

		if (isMobile && navigator.share) {
			// Mobile: Use Web Share API
			navigator.share({
					text: shareMessage
				})
				.then(() => console.log('Shared successfully'))
				.catch(err => {
					console.error('Share failed:', err);
					copyToClipboard(shareMessage);
				});
		} else {
			copyToClipboard(shareMessage);
		}
	}

	function copyToClipboard(message) {
		navigator.clipboard.writeText(message).then(() => {
			const lightbox = document.createElement('div');
			lightbox.innerText = 'Booking message copied to clipboard!';
			lightbox.style.position = 'fixed';
			lightbox.style.top = '50%';
			lightbox.style.left = '50%';
			lightbox.style.transform = 'translate(-50%, -50%)';
			lightbox.style.padding = '10px';
			lightbox.style.background = '#333';
			lightbox.style.color = '#fff';
			lightbox.style.borderRadius = '5px';
			document.body.appendChild(lightbox);
			setTimeout(() => lightbox.remove(), 2000);
		}).catch(err => console.error('Failed to copy:', err));
	}
</script>

<?php get_footer(); ?>