<?php
/*
* Template Name: Xola Experiences
*/
$xola_base_url = get_field('api_mode', 'option');
$xola_seller_id = get_field('seller_id', 'option');
get_header();
?>
<div class="today-popup-overlay" style="display:none;">
    <div class="today-popup">
      <div class="popup-content">
        <svg width="154" height="154" viewBox="0 0 154 154" fill="none" xmlns="http://www.w3.org/2000/svg">
          <g filter="url(#filter0_dd_1189_3676)">
          <path d="M104.704 83.3206C100.663 83.3206 96.6958 82.6887 92.9361 81.4462C91.0939 80.8178 88.8291 81.3943 87.7047 82.5491L80.2838 88.1511C71.6777 83.5571 66.3765 78.2576 61.8452 69.7161L67.2824 62.4886C68.695 61.0778 69.2017 59.0171 68.5946 57.0835C67.3468 53.3041 66.713 49.3385 66.713 45.2961C66.7132 42.3758 64.3374 40 61.4173 40H49.2969C46.3768 40 44.001 42.3758 44.001 45.2959C44.001 78.7679 71.232 105.999 104.704 105.999C107.624 105.999 110 103.623 110 100.703V88.6163C110 85.6964 107.624 83.3206 104.704 83.3206Z" fill="url(#paint0_linear_1189_3676)"/>
          </g>
          <defs>
          <filter id="filter0_dd_1189_3676" x="0.000976562" y="0" width="153.999" height="153.999" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
          <feFlood flood-opacity="0" result="BackgroundImageFix"/>
          <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
          <feOffset dy="4"/>
          <feGaussianBlur stdDeviation="2"/>
          <feComposite in2="hardAlpha" operator="out"/>
          <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.25 0"/>
          <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_1189_3676"/>
          <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
          <feOffset dy="4"/>
          <feGaussianBlur stdDeviation="22"/>
          <feComposite in2="hardAlpha" operator="out"/>
          <feColorMatrix type="matrix" values="0 0 0 0 1 0 0 0 0 0.756863 0 0 0 0 0.027451 0 0 0 1 0"/>
          <feBlend mode="plus-darker" in2="effect1_dropShadow_1189_3676" result="effect2_dropShadow_1189_3676"/>
          <feBlend mode="normal" in="SourceGraphic" in2="effect2_dropShadow_1189_3676" result="shape"/>
          </filter>
          <linearGradient id="paint0_linear_1189_3676" x1="77.0005" y1="40" x2="77.0005" y2="105.999" gradientUnits="userSpaceOnUse">
          <stop stop-color="#242424"/>
          <stop offset="0.769231" stop-color="#363636"/>
          <stop offset="1"/>
          </linearGradient>
          </defs>
          </svg>   
          
          <h3>READY TO PLAY?</h3>
          <p>If you are looking to play within next 12 hours,<br> please call <a href="tel:415-997-8522">415-997-8522</a> to book your experience.</p>
          <button class="close-today">Thanks!</button>
      </div>
    </div>
  </div>
  <!-- Date Selection Banner -->
  <div class="date-banner" id="sticky-date">
    <div class="container">
      <div class="date-selector">
        <button class="date-nav-btn"><svg width="10" height="18" viewBox="0 0 10 18" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path d="M8.16992 1.76318L2.16992 9.00003L8.16992 16.2369" stroke="white" stroke-width="2"
              stroke-linecap="round" />
          </svg>
        </button>
        <div class="date-info">
          <div class="select-date-label">SELECT DATE</div>
          <div class="selected-date">THURSDAY JUNE 1st, 2025</div>
        </div>
        <button class="date-nav-btn"><svg width="9" height="18" viewBox="0 0 9 18" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path d="M1.16992 16.2368L7.16992 8.99997L1.16992 1.76313" stroke="white" stroke-width="2"
              stroke-linecap="round" />
          </svg>
        </button>
      </div>
    </div>
  </div>

  <!-- Instructions -->
  <div class="instructions">
    <div class="container">
	  <h1>BOOK YOUR EXPERIENCE</h1>
      <p>Select from the available experiences and timeslots to continue. Call <a href="tel:415-997-8522">415-997-8522</a> for same day bookings.</p>
    </div>
  </div>

  <!-- Main Content -->
  <main class="main-content">
    <div class="container">
      <!-- Date Selection Section -->
      <div class="date-selection-section">
        <h2 class="section-title">SELECT DATE, EXPERIENCE & TIMESLOT</h2>
        <div class="date-selector-main">
          <button class="date-nav-btn"><svg width="10" height="18" viewBox="0 0 10 18" fill="none"
              xmlns="http://www.w3.org/2000/svg">
              <path d="M8.16992 1.76318L2.16992 9.00003L8.16992 16.2369" stroke="black" stroke-width="2"
                stroke-linecap="round" />
            </svg>
          </button>
          <button class="date-display" id="dateSelector">
            <!-- THURSDAY JUNE 1st, 2025 -->
            <span>THURSDAY, JUNE 14, 2025</span>
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path
                d="M14.0994 0.941406H12.6877V2.35317C12.6877 2.63552 12.4524 2.82376 12.2171 2.82376C11.9818 2.82376 11.7465 2.63552 11.7465 2.35317V0.941406H4.2171V2.35317C4.2171 2.63552 3.9818 2.82376 3.74651 2.82376C3.51121 2.82376 3.27592 2.63552 3.27592 2.35317V0.941406H1.86415C1.15827 0.941406 0.640625 1.55317 0.640625 2.35317V4.04729H15.6994V2.35317C15.6994 1.55317 14.8524 0.941406 14.0994 0.941406ZM0.640625 5.03552V13.6473C0.640625 14.4943 1.15827 15.0591 1.91121 15.0591H14.1465C14.8994 15.0591 15.7465 14.4473 15.7465 13.6473V5.03552H0.640625ZM4.82886 12.9414H3.69945C3.51121 12.9414 3.32298 12.8002 3.32298 12.5649V11.3885C3.32298 11.2002 3.46415 11.012 3.69945 11.012H4.87592C5.06415 11.012 5.25239 11.1532 5.25239 11.3885V12.5649C5.20533 12.8002 5.06415 12.9414 4.82886 12.9414ZM4.82886 8.70611H3.69945C3.51121 8.70611 3.32298 8.56494 3.32298 8.32964V7.15317C3.32298 6.96494 3.46415 6.7767 3.69945 6.7767H4.87592C5.06415 6.7767 5.25239 6.91788 5.25239 7.15317V8.32964C5.20533 8.56494 5.06415 8.70611 4.82886 8.70611ZM8.59357 12.9414H7.4171C7.22886 12.9414 7.04063 12.8002 7.04063 12.5649V11.3885C7.04063 11.2002 7.1818 11.012 7.4171 11.012H8.59357C8.7818 11.012 8.97004 11.1532 8.97004 11.3885V12.5649C8.97004 12.8002 8.82886 12.9414 8.59357 12.9414ZM8.59357 8.70611H7.4171C7.22886 8.70611 7.04063 8.56494 7.04063 8.32964V7.15317C7.04063 6.96494 7.1818 6.7767 7.4171 6.7767H8.59357C8.7818 6.7767 8.97004 6.91788 8.97004 7.15317V8.32964C8.97004 8.56494 8.82886 8.70611 8.59357 8.70611ZM12.3583 12.9414H11.1818C10.9936 12.9414 10.8053 12.8002 10.8053 12.5649V11.3885C10.8053 11.2002 10.9465 11.012 11.1818 11.012H12.3583C12.5465 11.012 12.7347 11.1532 12.7347 11.3885V12.5649C12.7347 12.8002 12.5936 12.9414 12.3583 12.9414ZM12.3583 8.70611H11.1818C10.9936 8.70611 10.8053 8.56494 10.8053 8.32964V7.15317C10.8053 6.96494 10.9465 6.7767 11.1818 6.7767H12.3583C12.5465 6.7767 12.7347 6.91788 12.7347 7.15317V8.32964C12.7347 8.56494 12.5936 8.70611 12.3583 8.70611Z"
                fill="#ff0000" />
            </svg>


          </button>
          <button class="date-nav-btn"><svg width="9" height="18" viewBox="0 0 9 18" fill="none"
              xmlns="http://www.w3.org/2000/svg">
              <path d="M1.16992 16.2368L7.16992 8.99997L1.16992 1.76313" stroke="black" stroke-width="2"
                stroke-linecap="round" />
            </svg>
          </button>
        </div>
      </div>

      <!-- Experience Selection -->
      <div class="experience-section">

		  <div class="experiences-grid"></div>

      </div>
    </div>
  </main>

	<!-- /////more-detail overlay////// -->
  <div class="more-detail-overlay" id="detailOverlay"></div>

  <!-- Calendar Popup -->
  <div class="calendar-popup" id="calendarPopup">
    <div class="calendar-overlay" id="calendarOverlay"></div>
    <div class="calendar-container">
      <div class="calendar-header">
        <div class="calendar-nav">
          <button class="nav-arrow" id="prevMonth"><svg width="10" height="18" viewBox="0 0 10 18" fill="none"
              xmlns="http://www.w3.org/2000/svg">
              <path d="M8.16992 1.76318L2.16992 9.00003L8.16992 16.2369" stroke="white" stroke-width="2"
                stroke-linecap="round" />
            </svg></button>
          <h3 id="currentMonth">JUNE 2025</h3>
          <button class="nav-arrow" id="nextMonth"><svg width="9" height="18" viewBox="0 0 9 18" fill="none"
              xmlns="http://www.w3.org/2000/svg">
              <path d="M1.16992 16.2368L7.16992 8.99997L1.16992 1.76313" stroke="white" stroke-width="2"
                stroke-linecap="round" />
            </svg>
          </button>
        </div>
      </div>
      <div class="calendar-grid">
        <div class="calendar-days">
          <div class="day-header">Su</div>
          <div class="day-header">Mo</div>
          <div class="day-header">Tu</div>
          <div class="day-header">We</div>
          <div class="day-header">Th</div>
          <div class="day-header">Fr</div>
          <div class="day-header">Sa</div>
        </div>
        <div class="calendar-dates" id="calendarDates">
          <!-- Calendar dates will be generated by JavaScript -->
        </div>
      </div>
    </div>
  </div>

<script>
class CalendarPopup {
  constructor() {
    this.currentDate = new Date(); // Set to current date 
	  // this.currentDate.setDate(this.currentDate.getDate() + 1); // make it tomorrow
    this.selectedDate = new Date(); // Set to current date
	  // this.selectedDate.setDate(this.selectedDate.getDate() + 1); // make it tomorrow
    this.minDate = new Date();
    this.minDate.setHours(0, 0, 0, 0);
    
    this.monthNames = [
      'JANUARY', 'FEBRUARY', 'MARCH', 'APRIL', 'MAY', 'JUNE',
      'JULY', 'AUGUST', 'SEPTEMBER', 'OCTOBER', 'NOVEMBER', 'DECEMBER'
    ];

    this.init();
  }

  init() {
    if (!document.getElementById('calendarPopup') || !document.getElementById('calendarDates')) {
      console.error('Required calendar elements are missing in the DOM.');
      return;
    }
    this.bindEvents();
    this.updateCalendar();
    this.updateDateButtons();
  }

  bindEvents() {
    const dateSelector = document.getElementById('dateSelector');
    const calendarClose = document.getElementById('calendarClose');
    const calendarOverlay = document.getElementById('calendarOverlay');
    const calendarContainer = document.querySelector('.calendar-container');
    const prevMonth = document.getElementById('prevMonth');
    const nextMonth = document.getElementById('nextMonth');

    if (dateSelector) dateSelector.addEventListener('click', () => this.showCalendar());
    if (calendarClose) calendarClose.addEventListener('click', () => this.hideCalendar());
    if (calendarOverlay) {
      calendarOverlay.addEventListener('click', (e) => {
        if (e.target === calendarOverlay) {
          this.hideCalendar();
        }
      });
    }
    if (calendarContainer) {
      calendarContainer.addEventListener('click', (e) => {
        e.stopPropagation();
      });
    }
    if (prevMonth) prevMonth.addEventListener('click', () => this.previousMonth());
    if (nextMonth) nextMonth.addEventListener('click', () => this.nextMonth());

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        this.hideCalendar();
      }
    });
  }

  showCalendar() {
    const popup = document.getElementById('calendarPopup');
    if (popup) {
      popup.classList.add('active');
      document.body.style.overflow = 'hidden';
    }
  }

  hideCalendar() {
    const popup = document.getElementById('calendarPopup');
    if (popup) {
      popup.classList.remove('active');
      document.body.style.overflow = '';
    }
  }

  previousMonth() {
    const nextMonth = new Date(this.currentDate);
    nextMonth.setMonth(this.currentDate.getMonth() - 1);
    if (nextMonth.getFullYear() < this.minDate.getFullYear() ||
        (nextMonth.getFullYear() === this.minDate.getFullYear() && nextMonth.getMonth() < this.minDate.getMonth())) {
      return; // Don't go to a month before minDate
    }
    this.currentDate.setMonth(this.currentDate.getMonth() - 1);
    this.updateCalendar();
  }

  nextMonth() {
    this.currentDate.setMonth(this.currentDate.getMonth() + 1);
    this.updateCalendar();
  }

  updateCalendar() {
    const monthElement = document.getElementById('currentMonth');
    const datesContainer = document.getElementById('calendarDates');

    if (!monthElement || !datesContainer) return;

    monthElement.textContent = `${this.monthNames[this.currentDate.getMonth()]} ${this.currentDate.getFullYear()}`;
    datesContainer.innerHTML = '';

    const firstDay = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth(), 1);
    const lastDay = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth() + 1, 0);
    const startDate = new Date(firstDay);
    startDate.setDate(startDate.getDate() - firstDay.getDay());

    for (let i = 0; i < 42; i++) {
      const date = new Date(startDate);
      date.setDate(startDate.getDate() + i);

      const dateElement = document.createElement('div');
      dateElement.className = 'calendar-date';
      dateElement.textContent = date.getDate();

      if (date.getMonth() !== this.currentDate.getMonth()) {
        dateElement.classList.add('other-month');
      }

      if (date < this.minDate) {
        dateElement.classList.add('disabled');
      }

      if (this.isSameDate(date, this.selectedDate)) {
        dateElement.classList.add('selected');
      }

      dateElement.addEventListener('click', () => {
        if (date.getMonth() === this.currentDate.getMonth()) {
          this.selectDate(date);
        }
      });

      datesContainer.appendChild(dateElement);
    }
  }

  selectDate(date) {
    this.selectedDate = new Date(date);
    this.updateCalendar();
    this.updateDateButtons();
    this.hideCalendar();
    if (window.renderExperiences) {
      window.renderExperiences(this.selectedDate);
    }
  }

  updateDateButtons() {
    const options = {
      weekday: 'short',
      year: 'numeric',
      month: 'long',
      day: 'numeric'
    };
    const dateString = this.selectedDate.toLocaleDateString('en-US', options).toUpperCase();

    const selectedDateDisplay = document.querySelector('.selected-date');
    if (selectedDateDisplay) {
      selectedDateDisplay.textContent = dateString;
    }

    const dateSelector = document.getElementById('dateSelector');
    if (dateSelector) {
      const svg = dateSelector.querySelector('svg');
		//console.log(dateString);
      dateSelector.innerHTML = `<span>${dateString}</span>`;
      if (svg) {
        dateSelector.appendChild(svg);
      }
    }
  }

  isSameDate(date1, date2) {
    return date1.getDate() === date2.getDate() &&
      date1.getMonth() === date2.getMonth() &&
      date1.getFullYear() === date2.getFullYear();
  }
}

function formatMilitaryTime(timeStr) {
  // Pad the time string to ensure 4 digits (e.g., '915' → '0915')
  timeStr = timeStr.padStart(4, '0');
  const hours = parseInt(timeStr.slice(0, 2), 10);
  const minutes = timeStr.slice(2);
  const period = hours >= 12 ? 'PM' : 'AM';
  const adjustedHours = hours % 12 || 12;
  return `${adjustedHours}:${minutes.padStart(2, '0')}${period}`;
}
	
// Format date to YYYY-MM-DD in local time
const formatLocalDate = (date) => {
  const year = date.getFullYear();
  const month = String(date.getMonth() + 1).padStart(2, '0'); // Months are 0-based
  const day = String(date.getDate()).padStart(2, '0');
  return `${year}-${month}-${day}`;
};

async function fetchAndRenderExperiences(selectedDate, apiBaseUrl, xolaSellerId) {

  const todayPopup = document.querySelector('.today-popup-overlay');

  //const selectedDateStr = selectedDate.toISOString().split('T')[0];
	//const todayStr = new Date().toISOString().split('T')[0];
	const selectedDateStr = formatLocalDate(selectedDate);
	const todayStr = formatLocalDate(new Date());

	console.log(selectedDateStr);
	console.log(todayStr);
	
	if(todayStr === selectedDateStr) {
		todayPopup.style.display = 'block';
    document.querySelector('.date-selector-main .date-nav-btn:first-child').classList.add('disabled');
    document.querySelector('.date-selector .date-nav-btn:first-child').classList.add('disabled');
	}
  else {
    document.querySelector('.date-selector-main .date-nav-btn:first-child').classList.remove('disabled');
    document.querySelector('.date-selector .date-nav-btn:first-child').classList.remove('disabled');
  }

	document.querySelector('.close-today').addEventListener('click', () => {
		if (todayPopup) {
			todayPopup.style.display = 'none';
		}
	});

  try {
    const experiencesGrid = document.querySelector('.experiences-grid');
    if (!experiencesGrid) {
      console.error('Experiences grid not found in the DOM');
      return;
    }

    // Show loading indicator
    experiencesGrid.innerHTML = '<p>Loading Real-time Availability</p><div class="loading-spinner"></div>';
	experiencesGrid.classList.add('flex');
	experiencesGrid.classList.remove('grid');

	
    const availabilityUrl = `${apiBaseUrl}/api/availability?seller=${xolaSellerId}&start=${selectedDateStr}&end=${selectedDateStr}`;
    
    const [experiencesResponse, availabilityResponse] = await Promise.all([
      fetch(`${apiBaseUrl}/api/experiences?seller=${xolaSellerId}`),
      fetch(availabilityUrl)
    ]);

    if (!experiencesResponse.ok || !availabilityResponse.ok) {
      throw new Error('Failed to fetch data from one or both APIs');
    }

    let experiences = await experiencesResponse.json();
    const availability = await availabilityResponse.json();

    // Handle experiences response if it's an object with a data array
    if (!Array.isArray(experiences)) {
      if (experiences.data && Array.isArray(experiences.data)) {
        experiences = experiences.data;
      } else {
        console.error('Experiences response is not an array or does not contain data:', experiences);
        throw new Error('Invalid experiences response format');
      }
    }

    // Filter availability to include only non-empty data
    const validAvailability = Object.entries(availability).filter(([_, avail]) => avail && typeof avail === 'object' && Object.keys(avail).length > 0);

    // Match experiences with valid availability
    const matchedExperiences = experiences.filter(exp =>
      validAvailability.some(([expId]) => expId === exp.id)
    );

    experiencesGrid.innerHTML = '';
	experiencesGrid.classList.add('grid');
	experiencesGrid.classList.remove('flex');

    // Define classes to cycle through
    const classList = ['edison', 'roosevelt', 'attraction', 'houdini'];

    matchedExperiences.forEach((exp, index) => {
      if (exp.name.includes("Game Room")) {
        return; // Skip to the next iteration
      }
      // Get availability for this experience
      const availData = validAvailability.find(([expId]) => expId === exp.id)?.[1] || {};

      // Get timeslots for the selected date
      const timeslots = availData[selectedDateStr]
        ? Object.entries(availData[selectedDateStr]).map(([time, available]) => ({
            time: formatMilitaryTime(time),
            timeRaw: time.padStart(4, '0'),
            disabled: available === 0
          }))
        : [];

        console.log(availData);

      // Sort timeslots chronologically
      timeslots.sort((a, b) => {
        const timeA = new Date(`1970-01-01T${a.time.replace(/(AM|PM)/, '')}:00${a.time.match(/(AM|PM)/)[0]}`);
        const timeB = new Date(`1970-01-01T${b.time.replace(/(AM|PM)/, '')}:00${b.time.match(/(AM|PM)/)[0]}`);
        return timeA - timeB;
      });

      // Generate Swiper slides from medias array or fallback to default image
      let swiperSlides = '';
      if (exp.medias?.length > 0) {
        exp.medias.forEach(img => {
         	// Remove query parameters from img.src
			const cleanSrc = img.src.split('?')[0];
			swiperSlides += `<div class="swiper-slide"><img src="${cleanSrc}"></div>`;
        });
      } else {
        const defaultImage = `<?php echo site_url(); ?>/wp-content/uploads/2025/07/Group-${index + 6}.png`;
        swiperSlides = `<div class="swiper-slide"><img src="${defaultImage}"></div>`;
      }

      // Assign class from classList, cycling through edison, roosevelt, attraction, houdini
      const experienceClass = classList[index % classList.length];

      console.log(timeslots);

      // Generate timeslot HTML (two per row)
      const timeslotRows = [];
      for (let i = 0; i < timeslots.length; i += 2) {
        const slot1 = timeslots[i];
        const slot2 = timeslots[i + 1];
		  
        timeslotRows.push(`
		  	<div class="timeslot-row">
			  <a class="timeslot${slot1.disabled ? ' disabled' : ''}" ${slot1.disabled ? '' : `href="/checkout/?experience=${exp.id}&time=${slot1.timeRaw}&date=${selectedDateStr}"`}>${slot1.time}</a>
			  ${slot2 ? `<a class="timeslot${slot2.disabled ? ' disabled' : ''}" ${slot2.disabled ? '' : `href="/checkout/?experience=${exp.id}&time=${slot2.timeRaw}&date=${selectedDateStr}"`}>${slot2.time}</a>` : ''}
			</div>
        `);
      }
		var experiencePrice = exp.price;

		if (exp.catalog && exp.catalog.items) {
            const roomItem = exp.catalog.items.find(item => item.name === "Room");
            if (roomItem && roomItem.prices && roomItem.prices.priceWithTaxesAndFees) {
                experiencePrice = roomItem.prices.priceWithTaxesAndFees.min;
            }
        }

      // Generate experience card HTML with dynamic class and Swiper slides
      const experienceHtml = `
        <div class="experience-card ${exp.id} edison">
          <div class="experience-image">
            <div class="swiper mySwiper">
              <div class="swiper-wrapper">
                ${swiperSlides}
              </div>
              <div class="swiper-button-next"></div>
              <div class="swiper-button-prev"></div>
            </div>
          </div>
          <div class="experience-content experience-content-main">
            <h3 class="experience-title">${exp.name?.replace(/Escape Room/gi, '').trim().toUpperCase() || 'EXPERIENCE'}</h3>
            <p class="experience-subtitle">Escape Room</p>
            <div class="experience-stats">
              <div class="stat">
                <div class="stat-number">${exp.duration}</div>
                <div class="stat-label">Minutes</div>
              </div>
              <div class="stat-divider">|</div>
              <div class="stat">
                <div class="stat-number">${exp.capacity?.min || 4}-${exp.capacity?.max || 8}</div>
                <div class="stat-label">Players</div>
              </div>
              <div class="stat-divider">|</div>
              <div class="stat">
                <div class="stat-number">$${experiencePrice}</div>
                <div class="stat-label">Per Private Room</div>
              </div>
            </div>
            <button class="room-details-btn ${exp.id}-btn">ROOM DETAILS</button>
          </div>
          <div class="timeslots">
            ${timeslotRows.join('') || '<p>No timeslots available for this date.</p>'}
          </div>
          <div class="more-detail-popup ${exp.id} edison">
            <div class="experience-content">
              <h3 class="experience-title">${exp.name?.replace(/Escape Room/gi, '').trim().toUpperCase() || 'EXPERIENCE'}</h3>
              <p class="experience-subtitle">Escape Room</p>
              <p class="more-detail-para">${exp.desc}</p>
              <div class="experience-stats">
                <div class="stat">
                  <div class="stat-number">${exp.duration}</div>
                  <div class="stat-label">Minutes</div>
                </div>
                <div class="stat-divider">|</div>
                <div class="stat">
                  <div class="stat-number">${exp.capacity?.min || 4}-${exp.capacity?.max || 8}</div>
                  <div class="stat-label">Players</div>
                </div>
                <div class="stat-divider">|</div>
                <div class="stat">
                  <div class="stat-number">$${experiencePrice}</div>
                  <div class="stat-label">Per Private Room</div>
                </div>
              </div>
              <button class="room-details-btn more-close-btn">CLOSE</button>
            </div>
          </div>
        </div>
      `;
      experiencesGrid.insertAdjacentHTML('beforeend', experienceHtml);
	  window.scrollTo({
		  top: 0,
		  behavior: 'smooth'
	  });
    });

    // Re-initialize Swiper for new carousels
    document.querySelectorAll('.mySwiper').forEach(swiperEl => {
      new Swiper(swiperEl, {
        navigation: {
          nextEl: '.swiper-button-next',
          prevEl: '.swiper-button-prev',
        },
      });
    });

    // Re-bind timeslot event listeners
    const timeslots = document.querySelectorAll('.timeslot:not(.disabled)');
    timeslots.forEach(timeslot => {
      timeslot.addEventListener('click', function (e) {
        const originalText = this.textContent;
        this.textContent = 'RESERVING...';
        setTimeout(() => {
            this.textContent = originalText;
        }, 5000);
      });
    });

    // Re-bind room details popup event listeners
    const overlay = document.getElementById('detailOverlay');
    document.querySelectorAll('.room-details-btn:not(.more-close-btn)').forEach(btn => {
      btn.addEventListener('click', () => {
        const container = btn.parentElement.parentElement;
        const popup = container.querySelector('.more-detail-popup');
        if (popup) {
          overlay.classList.add('active');
          popup.classList.add('active');
        }
      });
    });

    document.querySelectorAll('.more-close-btn').forEach(closeBtn => {
      closeBtn.addEventListener('click', () => {
        const popup = closeBtn.closest('.more-detail-popup');
        if (popup) {
          overlay.classList.remove('active');
          popup.classList.remove('active');
        }
      });
    });

  } catch (error) {
    console.error('Error fetching or rendering experiences:', error);
    const experiencesGrid = document.querySelector('.experiences-grid');
    if (experiencesGrid) {
      experiencesGrid.innerHTML = '<p>Error loading experiences. Please try again later.</p>';
    }
  }
}

document.addEventListener('DOMContentLoaded', function () {
  // Initialize the calendar popup
  const calendarInstance = new CalendarPopup();
  const apiBaseUrl = '<?php echo $xola_base_url; ?>';
  const xolaSellerId = '<?php echo $xola_seller_id; ?>';

  // Store render function globally
  window.renderExperiences = (selectedDate) => fetchAndRenderExperiences(selectedDate, apiBaseUrl, xolaSellerId);

  // Set initial date to tomorrow
  const tomorrow = new Date();
  //tomorrow.setDate(tomorrow.getDate() + 1);
  //tomorrow.setHours(0, 0, 0, 0);
  calendarInstance.selectedDate = tomorrow;

  // const tomorrow = new Date();
  // tomorrow.setDate(tomorrow.getDate() + 1);

  // const utcTomorrow = new Date(Date.UTC(
  //   tomorrow.getFullYear(),
  //   tomorrow.getMonth(),
  //   tomorrow.getDate(),
  //   0, 0, 0
  // ));

  // calendarInstance.selectedDate = utcTomorrow;

  // Initial render with tomorrow's date
  fetchAndRenderExperiences(calendarInstance.selectedDate, apiBaseUrl, xolaSellerId);

  console.log('calendarInstance.selectedDate: ' + calendarInstance.selectedDate);

  // Date navigation functionality
  const dateNavBtns = document.querySelectorAll('.date-nav-btn');
  dateNavBtns.forEach(btn => {
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      const currentDate = new Date(calendarInstance.selectedDate);
      if (this.querySelector('svg path').getAttribute('d').includes('M8.16992')) { // Left arrow
        currentDate.setDate(currentDate.getDate() - 1);
      } else { // Right arrow
        currentDate.setDate(currentDate.getDate() + 1);
      }
      calendarInstance.selectedDate = currentDate;
      calendarInstance.updateDateButtons();
      calendarInstance.updateCalendar();
      window.renderExperiences(currentDate);
    });
  });

  // Book now button functionality
  const bookNowBtn = document.querySelector('.book-now-btn');
  if (bookNowBtn) {
    bookNowBtn.addEventListener('click', function () {
      alert('Booking system would open here');
    });
  }

  // Navigation menu functionality
  const navItems = document.querySelectorAll('.nav-item');
  navItems.forEach(item => {
    item.addEventListener('click', function () {
      console.log(`Navigation to ${this.textContent} clicked`);
    });
  });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get elements
    var header = document.getElementById("sticky-date");
    var dateSelector = document.getElementById("dateSelector");
    var desktopHeader = document.getElementById("ast-desktop-header");
	var selectedDate = document.querySelector(".selected-date");
    
    // Get the offset position of dateSelector
    var sticky = dateSelector.getBoundingClientRect().top + window.pageYOffset;
    
    // Get the height of ast-desktop-header
    var headerHeight = desktopHeader.offsetHeight + 'px';
    
    // Set initial state
    header.classList.remove('show');
    
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > sticky) {
            header.style.position = 'sticky';
            header.style.top = '132px';
            header.classList.add('show');
        } else {
            header.classList.remove('show');
        }
    });
	
	selectedDate.addEventListener('click', function(){
		dateSelector.click();
	});
});
</script>

<?php get_footer(); ?>