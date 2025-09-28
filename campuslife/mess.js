
function showContent(type) {
  let content = "";
  if (type === "bird") {
    content = `<div class=\"d-flex gap-4 \">
      <div class=\"border border-success border-2 container rounded-4\">
        <div class=\"d-flex justify-content-evenly align-items-center\">
          <p><i class=\"bi bi-stopwatch text-success\"></i> Breakfast <br> <span class=\"fs-6 text-secondary\">7:00am - 10:00am</span></p>
          <div class=\"\">
            <button class=\"rsvpButton btn btn-success\">Attending</button>
          </div>
        </div>
        <div class=\"container\">
          <p class=\" text-start text-success\">Today's Items</p>
          <ul class=\" text-start \">
            <li>Idli Sambhar</li>
            <li>Upma</li>
            <li>Bread Toast</li>
            <li>Tea/ Coffee</li>
            <li>Milk</li>
          </ul>
        </div>
        <div class=\"container\">
          <p><i class=\"bi bi-star-fill text-warning\"></i><i class=\"bi bi-star-fill text-warning\"></i><i
              class=\"bi bi-star-fill text-warning\"></i><i class=\"bi bi-star-fill text-warning\"></i><i
              class=\"bi bi-star-fill text-secondary\"></i> 4.2</p>
        </div>
        <button type=\"button\" class=\"btn btn-success container mt-3\" data-bs-toggle=\"modal\"
          data-bs-target=\"#exampleModal\">
          Rate This Meal
        </button>
        <div class=\"mt-3\"></div>
        <div class=\"modal fade\" id=\"exampleModal\" tabindex=\"-1\" aria-labelledby=\"exampleModalLabel\"
          aria-hidden=\"true\">
          <div class=\"modal-dialog\">
            <div class=\"modal-content\">
              <div class=\"modal-header\">
                <h1 class=\"modal-title fs-5\" id=\"exampleModalLabel\">Rate Your Meal</h1>
                <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"modal\"
                  aria-label=\"Close\"></button>
              </div>
              <div class=\"modal-body\">
                <div class=\"card p-4 shadow\">
                  <h5 class=\"mb-3 text-center\">Rate Here</h5>
                  <div class=\"rating d-flex justify-content-center\">
                    <i class=\"bi bi-star\" data-index=\"1\"></i>
                    <i class=\"bi bi-star\" data-index=\"2\"></i>
                    <i class=\"bi bi-star\" data-index=\"3\"></i>
                    <i class=\"bi bi-star\" data-index=\"4\"></i>
                    <i class=\"bi bi-star\" data-index=\"5\"></i>
                  </div>
                  <p class=\"text-center mt-3\" id=\"rating-value\">Your rating: 0</p>
                </div>
              </div>
              <div class=\"modal-footer\">
                <button type=\"button\" class=\"btn btn-secondary\" data-bs-dismiss=\"modal\">Close</button>
                <button type=\"button\" class=\"btn btn-success\">Save changes</button>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class=\"border border-success border-2  container rounded-4\">
        <div class=\"d-flex justify-content-evenly align-items-center\">
          <p><i class=\"bi bi-stopwatch text-success\"></i> Lunch <br> <span class=\"fs-6 text-secondary\">12:00pm - 3:00pm</span></p>
          <div class=\"\">
            <button class=\"rsvpButton btn btn-success\">Attending</button>
          </div>
        </div>
        <div class=\"container\">
          <p class=\" text-start text-success\">Today's Items</p>
          <ul class=\" text-start \">
            <li>Dal Rice</li>
            <li>Salad</li>
            <li>Vegetable Sabzi</li>
            <li>Roti</li>
            <li>Pickle</li>
          </ul>
        </div>
        <div class=\"container\">
          <p><i class=\"bi bi-star-fill text-warning\"></i><i class=\"bi bi-star-fill text-warning\"></i><i
              class=\"bi bi-star-fill text-warning\"></i><i class=\"bi bi-star-fill text-warning\"></i><i
              class=\"bi bi-star-fill text-secondary\"></i> 4.2</p>
        </div>
        <button type=\"button\" class=\"btn btn-success container mt-3\" data-bs-toggle=\"modal\"
          data-bs-target=\"#exampleModal\">
          Rate This Meal
        </button>
        <div class=\"mt-3\"></div>
        <div class=\"modal fade\" id=\"exampleModal\" tabindex=\"-1\" aria-labelledby=\"exampleModalLabel\"
          aria-hidden=\"true\">
          <div class=\"modal-dialog\">
            <div class=\"modal-content\">
              <div class=\"modal-header\">
                <h1 class=\"modal-title fs-5\" id=\"exampleModalLabel\">Rate Your Meal</h1>
                <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"modal\"
                  aria-label=\"Close\"></button>
              </div>
              <div class=\"modal-body\">
                <div class=\"card p-4 shadow\">
                  <h5 class=\"mb-3 text-center\">Rate Here</h5>
                  <div class=\"rating d-flex justify-content-center\">
                    <i class=\"bi bi-star\" data-index=\"1\"></i>
                    <i class=\"bi bi-star\" data-index=\"2\"></i>
                    <i class=\"bi bi-star\" data-index=\"3\"></i>
                    <i class=\"bi bi-star\" data-index=\"4\"></i>
                    <i class=\"bi bi-star\" data-index=\"5\"></i>
                  </div>
                  <p class=\"text-center mt-3\" id=\"rating-value\">Your rating: 0</p>
                </div>
              </div>
              <div class=\"modal-footer\">
                <button type=\"button\" class=\"btn btn-secondary\" data-bs-dismiss=\"modal\">Close</button>
                <button type=\"button\" class=\"btn btn-success\">Save changes</button>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class=\"border border-success border-2  container rounded-4\">
        <div class=\"d-flex justify-content-evenly align-items-center\">
          <p><i class=\"bi bi-stopwatch text-success\"></i> Dinner <br> <span class=\"fs-6 text-secondary\">7:00pm - 10:00pm</span></p>
          <div class=\"\">
            <button class=\"rsvpButton btn btn-success\">Attending</button>
          </div>
        </div>
        <div class=\"container\">
          <p class=\" text-start text-success\">Today's Items</p>
          <ul class=\" text-start \">
            <li>Pulav</li>
            <li>Raita</li>
            <li>Dal</li>
            <li>Papad</li>
            <li>Sweet Dish</li>
          </ul>
        </div>
        <div class=\"container\">
          <p><i class=\"bi bi-star-fill text-warning\"></i><i class=\"bi bi-star-fill text-warning\"></i><i
              class=\"bi bi-star-fill text-warning\"></i><i class=\"bi bi-star-fill text-warning\"></i><i
              class=\"bi bi-star-fill text-secondary\"></i> 4.2</p>
        </div>
        <button type=\"button\" class=\"btn btn-success container mt-3\" data-bs-toggle=\"modal\"
          data-bs-target=\"#exampleModal\">
          Rate This Meal
        </button>
        <div class=\"mt-3\"></div>
        <div class=\"modal fade\" id=\"exampleModal\" tabindex=\"-1\" aria-labelledby=\"exampleModalLabel\"
          aria-hidden=\"true\">
          <div class=\"modal-dialog\">
            <div class=\"modal-content\">
              <div class=\"modal-header\">
                <h1 class=\"modal-title fs-5\" id=\"exampleModalLabel\">Rate Your Meal</h1>
                <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"modal\"
                  aria-label=\"Close\"></button>
              </div>
              <div class=\"modal-body\">
                <div class=\"card p-4 shadow\">
                  <h5 class=\"mb-3 text-center\">Rate Here</h5>
                  <div class=\"rating d-flex justify-content-center\">
                    <i class=\"bi bi-star\" data-index=\"1\"></i>
                    <i class=\"bi bi-star\" data-index=\"2\"></i>
                    <i class=\"bi bi-star\" data-index=\"3\"></i>
                    <i class=\"bi bi-star\" data-index=\"4\"></i>
                    <i class=\"bi bi-star\" data-index=\"5\"></i>
                  </div>
                  <p class=\"text-center mt-3\" id=\"rating-value\">Your rating: 0</p>
                </div>
              </div>
              <div class=\"modal-footer\">
                <button type=\"button\" class=\"btn btn-secondary\" data-bs-dismiss=\"modal\">Close</button>
                <button type=\"button\" class=\"btn btn-success\">Save changes</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>`;
  } else if (type === "animal") {
    content =
      '<div>' +
      '<div class="d-flex align-items-center justify-content-center">' +
      '<p class="fs-3 text-center border-bottom border-success border-2 rounded-4 px-3 py-2" id="line">This Week\'s Special Menu <br /><span class="fs-6 text-secondary">Plan your meals for the entire week</span></p>' +
      '</div>' +
      '<div class="d-flex flex-wrap gap-4 align-items-center justify-content-center">' +
      '<div class="w-25 h-25 border border-success rounded-4 d-flex align-items-center justify-content-center">' +
      '<p class="fw-bold fs-4 text-success">Monday<br /><span class="fw-light fs-6 text-dark">North Indian Thali</span></p>' +
      '</div>' +
      '<div class="w-25 h-25 border border-success rounded-4 d-flex align-items-center justify-content-center">' +
      '<p class="fw-bold fs-4 text-success">Tuesday<br /><span class="fw-light fs-6 text-dark">South Indian Special</span></p>' +
      '</div>' +
      '<div class="w-25 h-25 border border-success rounded-4 d-flex align-items-center justify-content-center">' +
      '<p class="fw-bold fs-4 text-success">Wednesday<br /><span class="fw-light fs-6 text-dark">Chinese Combo</span></p>' +
      '</div>' +
      '<div class="w-25 h-25 border border-success rounded-4 d-flex align-items-center justify-content-center">' +
      '<p class="fw-bold fs-4 text-success">Thursday<br /><span class="fw-light fs-6 text-dark">Punjabi Cuisine</span></p>' +
      '</div>' +
      '<div class="w-25 h-25 border border-success rounded-4 d-flex align-items-center justify-content-center">' +
      '<p class="fw-bold fs-4 text-success">Friday<br /><span class="fw-light fs-6 text-dark">Continental Menu</span></p>' +
      '</div>' +
      '<div class="w-25 h-25 border border-success rounded-4 d-flex align-items-center justify-content-center">' +
      '<p class="fw-bold fs-4 text-success">Saturday<br /><span class="fw-light fs-6 text-dark">Regional Special</span></p>' +
      '</div>' +
      '<div class="w-25 h-25 border border-success rounded-4 d-flex align-items-center justify-content-center">' +
      '<p class="fw-bold fs-4 text-success">Sunday<br /><span class="fw-light fs-6 text-dark">Chef\'s Choice</span></p>' +
      '</div>' +
      '<div class="w-25 h-25"></div>' +
      '<div class="w-25 h-25"></div>' +
      '</div>' +
      '</div>';
  } else if (type === "house") {
    content =
      '<div class="d-flex justify-content-evenly" id="zmain">' +
      '<div class="border border-success border-2 rounded-4 px-5" id="z1">' +
      '<div class="" id="">' +
      '<p class="fs-3 text-success fw-bold text-center border-bottom border-success rounded-4 px-3 py-2">Recent Feedback <br /><span class="fs-6 text-secondary">What students are saying about the food</span></p>' +
      '</div>' +
      '<div class="d-flex justify-content-between ">' +
      '<p class="fs-4 text-success text-start">Priya S. <br /><span class=" fs-6 text-dark">Excellent biryani today!</span></p>' +
      '<p class="text-secondary fs-6"><i class="bi bi-star-fill text-warning"></i><i class="bi bi-star-fill text-warning"></i><i class="bi bi-star-fill text-warning"></i><i class="bi bi-star-fill text-warning"></i><i class="bi bi-star-fill text-warning"></i><br />2h ago</p>' +
      '</div>' +
      '<div class="d-flex justify-content-between">' +
      '<p class="fs-4 text-success text-start">Rahul M. <br /><span class=" fs-6 text-dark">Dal was a bit salty, but overall okay.</span></p>' +
      '<p class="text-secondary fs-6"><i class="bi bi-star-fill text-warning"></i><i class="bi bi-star-fill text-warning"></i><i class="bi bi-star-fill text-warning"></i><i class="bi bi-star-fill text-secondary"></i><i class="bi bi-star-fill text-secondary"></i><br />4h ago</p>' +
      '</div>' +
      '<div class="d-flex justify-content-between">' +
      '<p class="fs-4 text-success text-start">Anjali K. <br /><span class=" fs-6 text-dark">Loved the variety in today\'s menu.</span></p>' +
      '<p class="text-secondary fs-6"><i class="bi bi-star-fill text-warning"></i><i class="bi bi-star-fill text-warning"></i><i class="bi bi-star-fill text-warning"></i><i class="bi bi-star-fill text-warning"></i><i class="bi bi-star-fill text-secondary"></i><br />6h ago</p>' +
      '</div>' +
      '<div class="d-flex justify-content-between">' +
      '<p class="fs-4 text-success text-start">Arjun P. <br /><span class=" fs-6 text-dark">Vegetables were overcooked.</span></p>' +
      '<p class="text-secondary fs-6"><i class="bi bi-star-fill text-warning"></i><i class="bi bi-star-fill text-warning"></i><i class="bi bi-star-fill text-secondary"></i><i class="bi bi-star-fill text-secondary"></i><i class="bi bi-star-fill text-secondary"></i><br />1d ago</p>' +
      '</div>' +
      '</div>' +
      '<div class="px-5 border border-2 border-success rounded-4" id="z2">' +
      '<div class="text-center">' +
      '<p class="fs-4 text-success fw-bold border-bottom border-2 border-success rounded-4">Food Quality Trends <br /><span class="fs-6 text-secondary mt-3">Track food quality over time</span></p>' +
      '</div>' +
      '<div class="">' +
      '<div class="d-flex justify-content-between">' +
      '<p class="text-success fs-4">Overall Rating</p>' +
      '<p class="fs-6 text-secondary"><i class="bi bi-star-fill text-warning fs-6"></i><i class="bi bi-star-fill text-warning fs-6"></i><i class="bi bi-star-fill text-warning fs-6"></i><i class="bi bi-star-fill text-warning fs-6"></i><i class="bi bi-star-fill text-secondary fs-6"></i> 4.2/5</p>' +
      '</div>' +
      '<div class="d-flex justify-content-between">' +
      '<p class="text-success fs-4">Total Reviews</p>' +
      '<p class="fs-6 text-secondary">164</p>' +
      '</div>' +
      '<div class="d-flex justify-content-between">' +
      '<p class="text-success fs-4">Waste Reduction</p>' +
      '<p class="fs-6 text-secondary">23%</p>' +
      '</div>' +
      '<div class="d-flex justify-content-between">' +
      '<p class="text-success fs-4">Student Satisfaction</p>' +
      '<p class="fs-6 text-secondary">87%</p>' +
      '</div>' +
      '</div>' +
      '</div>' +
      '</div>';
  }
  document.getElementById("content-container").innerHTML = content;
}

window.onload = function () {
  showContent('bird');

  // RSVP button logic for all buttons
  const rsvpButtons = document.querySelectorAll('.rsvpButton');
  rsvpButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (btn.textContent.trim() === 'Attending') {
        btn.textContent = 'Not Attending';
        btn.classList.replace('btn-success', 'btn-light');
      } else {
        btn.textContent = 'Attending';
        btn.classList.replace('btn-light', 'btn-success');
      }
    });
  });

  // Rating stars logic with persistence
  const stars = document.querySelectorAll('.rating i');
  const ratingValue = document.getElementById('rating-value');
  let selectedRating = 0;

  function updateStars(rating) {
    stars.forEach((s, i) => {
      s.classList.toggle('active', i < rating);
      s.classList.remove('bi-star-fill');
      s.classList.add(i < rating ? 'bi-star-fill' : 'bi-star');
    });
    ratingValue.textContent = `Your rating: ${rating}`;
  }

  if (stars.length && ratingValue) {
    stars.forEach((star, index) => {
      star.addEventListener('click', () => {
        selectedRating = index + 1;
        updateStars(selectedRating);
      });

      star.addEventListener('mouseover', () => {
        updateStars(index + 1);
      });

      star.addEventListener('mouseout', () => {
        updateStars(selectedRating);
      });
    });

    // Listen for modal show event to restore rating
    const modal = document.getElementById('exampleModal');
    if (modal) {
      modal.addEventListener('show.bs.modal', function () {
        updateStars(selectedRating);
      });
    }
  }
};