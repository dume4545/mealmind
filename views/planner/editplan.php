<?php
session_start();
require_once '../../app/helpers/auth.php';
requireAuth();

define('BASE_URL', '/mealmind/public');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="icon" href="/mealmind/public/assets/images/favicon.svg">
  <title>MealMind | Weekly Planner</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <style>
    body {
      background: #f9fafb;
      margin: 0;
    }

    .container {
      max-width: 1200px;
      margin: auto;
      padding: 2rem 1rem 3rem;
    }

    h2 {
      text-align: center;
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 2rem;
      color: #111827;
    }

    .planner {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
      gap: 1.5rem;
    }

    .day {
      background: #ffffff;
      border-radius: 18px;
      padding: 1.2rem 1rem 1.4rem;
      box-shadow: 0 8px 30px rgba(0,0,0,.06);
      display: flex;
      flex-direction: column;
      gap: .7rem;
      transition: transform .2s ease, box-shadow .2s ease;
    }

    .day:hover {
      transform: translateY(-4px);
      box-shadow: 0 14px 40px rgba(0,0,0,.1);
    }

    .day strong {
      text-align: center;
      font-size: 1.1rem;
      color: #4f46e5;
      margin-bottom: .5rem;
    }

    .slot {
      background: #f3f4f6;
      border-radius: 10px;
      padding: .7rem .6rem;
      font-size: .95rem;
      text-align: center;
      color: #374151;
      cursor: pointer;
      transition: background .2s ease, color .2s ease;
    }

    .slot:hover {
      background: #4f46e5;
      color: #ffffff;
    }

    @media (max-width: 640px) {
      h2 {
        font-size: 1.6rem;
      }
    }
    .modal {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

.modal.hidden {
  display: none;
}

.modal-content {
  background: white;
  padding: 1.5rem;
  border-radius: 14px;
  width: 90%;
  max-width: 420px;
  box-shadow: 0 20px 60px rgba(0,0,0,.2);
}

#recipeList {
  margin-top: 1rem;
  max-height: 250px;
  overflow-y: auto;
}

.recipe-item {
  padding: .6rem .7rem;
  border-radius: 8px;
  cursor: pointer;
  transition: background .15s ease;
}

.recipe-item:hover {
  background: #f3f4f6;
}
.download-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;

  margin-top: 25px;
  padding: 14px 26px;

  font-size: 1rem;
  font-weight: 600;
  letter-spacing: .3px;

  color: #ffffff;
  background: linear-gradient(135deg, #4f46e5, #7c3aed);

  border: none;
  border-radius: 12px;

  cursor: pointer;

  box-shadow:
    0 8px 20px rgba(79,70,229,.25),
    0 4px 10px rgba(0,0,0,.08);

  transition: all .25s ease;
}

.download-btn:hover {
  transform: translateY(-3px);
  box-shadow:
    0 14px 30px rgba(79,70,229,.35),
    0 6px 14px rgba(0,0,0,.12);

  background: linear-gradient(135deg, #4338ca, #6d28d9);
}

.download-btn:active {
  transform: translateY(-1px);
  box-shadow:
    0 6px 14px rgba(79,70,229,.25);
}

.download-btn::before {
  content: "📅";
  font-size: 1.1rem;
}
.save-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;

  padding: 14px 26px;

  font-size: 1rem;
  font-weight: 600;

  color: #ffffff;
  background: linear-gradient(135deg, #22c55e, #16a34a);

  border: none;
  border-radius: 12px;

  cursor: pointer;

  box-shadow:
    0 8px 20px rgba(34,197,94,.25),
    0 4px 10px rgba(0,0,0,.08);

  transition: all .25s ease;
}

.save-btn:hover {
  transform: translateY(-3px);
  box-shadow:
    0 14px 30px rgba(34,197,94,.35);
}

.save-btn::before {
  content: "💾";
}

.navbar a.logout {
            color: #ef4444;
        }


  </style>
</head>
<body>

<div class="navbar">
    <a href="/mealmind/public/home.php"> <strong>🍽 MealMind</strong></a>
    <div>
        <a href="/mealmind/public/home.php">Home</a>
        <a href="/mealmind/views/dashboard.php">Dashboard</a>
        <a href="/mealmind/views/planner/index.php">Planner</a>
        <a href="/mealmind/public/logout.php" class="logout">Logout</a>
    </div>
</div>

<div class="container">
  <h2>Weekly Meal Planner</h2>

 <div class="planner">
  <?php foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $day): ?>
    <div class="day">
      <strong><?= $day ?></strong>
      <div class="slot" data-day="<?= $day ?>" data-meal="Breakfast">+ Add meal</div>
      <div class="slot" data-day="<?= $day ?>" data-meal="Lunch">+ Add meal</div>
      <div class="slot" data-day="<?= $day ?>" data-meal="Dinner">+ Add meal</div>
    </div>
  <?php endforeach; ?>
</div>
<div id="mealModal" class="modal hidden">
  <div class="modal-content">

    <h3 id="modalTitle">Add Meal</h3>

    <input type="text" id="mealInput" placeholder="Enter meal name">

    <div style="margin-top:15px; display:flex; gap:10px;">
      <button id="saveMeal">Save</button>
      <button id="closeModal">Cancel</button>
   
    </div>


  </div>
</div>

   <div style="display:flex; gap:15px; margin-top:25px; flex-wrap:wrap;">

  <button class="download-btn" onclick="downloadPlanner()">
    Download Planner
  </button>

  <button class="save-btn" onclick="savePlanner()">
    Save Planner
  </button>

</div>

</div>
<script>
const weekStart = getWeekStart(new Date());
let selectedSlot = null;

const modal = document.getElementById('mealModal');
const mealInput = document.getElementById('mealInput');
const saveBtn = document.getElementById('saveMeal');
const closeBtn = document.getElementById('closeModal');


// Load existing meals
fetch(`/mealmind/public/api/get_meal_plan.php?week_start=${weekStart}`)
.then(res => res.json())
.then(data => {

    data.forEach(plan => {

        const slot = document.querySelector(
            `.slot[data-day="${plan.day}"][data-meal="${plan.meal_type}"]`
        );

        if (slot) {
            slot.textContent = plan.meal_text;
            slot.classList.add('filled');
        }

    });

});


// Slot click
document.querySelectorAll('.slot').forEach(slot => {

    slot.onclick = () => {

        selectedSlot = slot;

        mealInput.value = slot.classList.contains('filled')
            ? slot.textContent
            : '';

        modal.classList.remove('hidden');

    };

});


// Save meal
saveBtn.onclick = () => {

    const mealText = mealInput.value.trim();

    if (!mealText) {
        alert("Enter a meal");
        return;
    }

    fetch('/mealmind/public/api/save_meal_plan.php', {

        method: 'POST',

        headers: {
            'Content-Type': 'application/json'
        },

        body: JSON.stringify({

            day: selectedSlot.dataset.day,
            meal_type: selectedSlot.dataset.meal,
            meal_text: mealText,
            week_start: weekStart

        })

    })
    .then(res => res.json())
    .then(() => {

        selectedSlot.textContent = mealText;
        selectedSlot.classList.add('filled');

        modal.classList.add('hidden');

    });

};


// Close modal
closeBtn.onclick = () => {

    modal.classList.add('hidden');

};


// Get Monday of week
function getWeekStart(date) {

    const d = new Date(date);

    const day = d.getDay();

    const diff = d.getDate() - day + (day === 0 ? -6 : 1);

    d.setDate(diff);

    return d.toISOString().split('T')[0];

}
function downloadPlanner() {
    window.open(`/mealmind/public/api/download_plan.php?week_start=${weekStart}`);
}
function savePlanner() {

    const planner = [];

    document.querySelectorAll('.slot.filled').forEach(slot => {

        planner.push({
            day: slot.dataset.day,
            meal_type: slot.dataset.meal,
            meal_text: slot.textContent
        });

    });

    fetch('/mealmind/public/api/save_full_plan.php', {

        method: 'POST',

        headers: {
            'Content-Type': 'application/json'
        },

        body: JSON.stringify({
            week_start: weekStart,
            planner: planner
        })

    })
    .then(res => res.json())
    .then(data => {

        if (data.success) {

            alert("Planner saved successfully ✅");

        } else {

            alert("Failed to save planner");

        }

    });

}


</script>

</body>
</html>
