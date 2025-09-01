const form = document.getElementById('bookForm');
const message = document.getElementById('message');
const serviceSelect = document.getElementById('service_id');
const successModal = document.getElementById('successModal');

// Dummy client ID for now
let clientId = 101;

// Load services from backend
async function loadServices() {
  try {
    const res = await fetch("../../backend/services.php");
    const data = await res.json();

    serviceSelect.innerHTML = '<option value="">--Select Service--</option>';
    data.forEach(s => {
      let opt = document.createElement("option");
      opt.value = s.service_id;
      opt.textContent = s.service_name;
      serviceSelect.appendChild(opt);
    });
  } catch (err) {
    console.error("Error loading services:", err);
    message.textContent = "Error loading services.";
  }
}

// Show success modal
function showSuccessModal() {
  successModal.style.display = 'block';
  confetti({ particleCount: 120, spread: 70, origin: { y: 0.6 } });
  setTimeout(() => successModal.style.display = 'none', 2000);
}

// Handle booking submission
form.addEventListener('submit', async e => {
  e.preventDefault();
  message.textContent = '';

  const service_id = parseInt(serviceSelect.value);
  const preferred_date = document.getElementById('preferred_date').value;
  const location = document.getElementById('location').value.trim();

  if (!service_id || !preferred_date || !location) {
    message.textContent = "Please fill all fields.";
    return;
  }

  try {
    const res = await fetch("../../backend/bookings.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        client_id: clientId,
        service_id,
        preferred_date,
        location
      })
    });

    const result = await res.json();
    if (result.success) {
      showSuccessModal();
      form.reset();
      loadServices();
    } else {
      message.textContent = "Booking failed.";
      console.error(result.response);
    }
  } catch (err) {
    message.textContent = "Booking failed.";
    console.error("Error:", err);
  }
});

// Initial load
loadServices();
