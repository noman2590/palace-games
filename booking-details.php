<?php
/*
* Template Name: Booking Details
*/
get_header();
?>

<main class="main-content">
  <section class="booking-progress">
    <h2>PAYMENT SUCCESSFUL!</h2>
    <div class="progress-steps">
      <div class="step active">
        <span class="step-number">1</span>
      </div>
      <div class="step-connector "></div>
      <div class="step active">
        <span class="step-number">2</span>
      </div>
      <div class="step-connector"></div>
      <div class="step active check-img">
        <svg class="step-number span2" width="17" height="15" viewBox="0 0 17 15" fill="none"
          xmlns="http://www.w3.org/2000/svg">
          <path
            d="M6.23425 14.9518C5.9468 14.9518 5.6774 14.8441 5.47976 14.6465L0.773161 9.79616C0.324058 9.38301 0.306126 8.68241 0.737198 8.23331C1.15034 7.78421 1.85094 7.76627 2.30004 8.19735L5.74916 10.6584C5.94677 10.8381 6.25215 10.8021 6.4138 10.5866L14.5875 0.490761C14.9467 0.00569746 15.6473 -0.102055 16.1324 0.27523C16.6174 0.63448 16.7252 1.33508 16.3479 1.82014L7.11436 14.5028C6.91675 14.7543 6.62929 14.916 6.3239 14.934C6.28807 14.9519 6.27009 14.9518 6.23425 14.9518Z"
            fill="black" />
        </svg>
      </div>
    </div>
  </section>
  
  <!-- Booking Content -->
    <section class="booking-content booking-done-content" style="display:none">
      <div class="headi-main-div">
        <h3>YOUR BOOKING IS CONFIRMED!</h3>
        <p>Share your booking with your team to get everyone prepared for the escape of their life.</p>
      </div>
      <div class="booking-container-3rd-step">
        <!-- Left Side - Room Details -->
        <div class="room-detail-main">
          <div class="room-details">
            <div class="room-image">
              <img src="" alt="The Edison Escape Room" />
            </div>

            <div class="room-info">

              <div class="detail-col">
                <h3 class="room-title"></h3>
                <span class="detail-label"><svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <g clip-path="url(#clip0_1139_1809)">
                      <path
                        d="M8 0C6.40935 0.00211004 4.88445 0.634929 3.75969 1.75969C2.63493 2.88445 2.00211 4.40935 2 6C2 10.3075 7.59 15.7025 7.8275 15.93C7.8737 15.9749 7.93558 16 8 16C8.06442 16 8.1263 15.9749 8.1725 15.93C8.41 15.7025 14 10.3075 14 6C13.9979 4.40935 13.3651 2.88445 12.2403 1.75969C11.1155 0.634929 9.59065 0.00211004 8 0ZM8 8.75C7.4561 8.75 6.92442 8.58871 6.47218 8.28654C6.01995 7.98437 5.66747 7.55488 5.45933 7.05238C5.25119 6.54988 5.19673 5.99695 5.30284 5.4635C5.40895 4.93005 5.67086 4.44005 6.05546 4.05546C6.44005 3.67086 6.93005 3.40895 7.4635 3.30284C7.99695 3.19673 8.54988 3.25119 9.05238 3.45933C9.55488 3.66747 9.98437 4.01995 10.2865 4.47218C10.5887 4.92442 10.75 5.4561 10.75 6C10.7496 6.72921 10.4597 7.42843 9.94406 7.94406C9.42843 8.45969 8.72921 8.74956 8 8.75Z"
                        fill="black" />
                    </g>
                    <defs>
                      <clipPath id="clip0_1139_1809">
                        <rect width="16" height="16" fill="white" />
                      </clipPath>
                    </defs>
                  </svg>
                  Palace of Fine Arts</span>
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

        </div>
      </div>
      <p class="disclaimer">
        Each room reservation accommodates a maximum of 8 players. Recommended minimum of 4 players. 
    <br>Players under 18 MUST be accompanied by an adult chaperone. Questions? Call us at 415-997-8522.
      </p>
    </section>
  
</main>

<script>
  document.addEventListener('DOMContentLoaded', function(){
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

    let discountTypeText;
		if(discountType == 'xola') {
			discountTypeText = 'Promo Code Applied';
		} else if(discountType == 'store_credit') {
			discountTypeText = 'Store Credit Applied';
		} else if(discountType == 'gift') {
			discountTypeText = 'Gift card applied';
		}

    
    if(roomImageSrc) {
      roomImage.src = roomImageSrc;
    }
    
    if(experienceDate) {
      roomDate.textContent = formatDate(experienceDate);
    }
    
    if(roomTimeRaw) {
      roomTime.textContent = formatTime(roomTimeRaw);
    }
    
    if(experienceName) {
      roomTitle.innerHTML = experienceName + '<br> Escape Room';
    }
    
    mainPrice.textContent = `$${experienceActual}`;;
    
    if(appliedCoupon){
      discountMain.classList.add('is-discounted');
      discountPrice.textContent = `$${experienceDiscounted}`;
      discountAllowed.style.display = 'block';
      discountAllowed.querySelector('p').innerHTML = `${discountTypeText}: <span>${appliedCoupon}</span>`;
    }
    else {
      discountPrice.remove();
    }
    
    if(roomImageSrc && experienceDate && roomTimeRaw && experienceName) {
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
  
</script>

<?php get_footer(); ?>