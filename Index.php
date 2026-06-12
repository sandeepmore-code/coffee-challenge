<!DOCTYPE html>
<html>

<head>

<title>Challenge Accepted 😎</title>

<link rel="stylesheet" href="style.css">

<meta name="viewport"
content="width=device-width, initial-scale=1">

</head>

<body>

<div class="container">

<section id="landing" class="page active">

<div class="card">

<h1>Challenge Accepted 😎</h1>

<p>
On 09-Jun-2026,
a challenge was issued.
</p>

<div class="quote">

"Let's see if you know how to."

</div>

<button onclick="showPage('timeline')">
Start Mission →
</button>

</div>

</section>

<section id="timeline" class="page">

<div class="card">

<h1>Previously On Gym Chronicles...</h1>

<div class="milestone">
✅ First wave ignored
</div>

<div class="milestone">
✅ Waving skills declared weak
</div>

<div class="milestone">
✅ Smile exchanges achieved
</div>

<div class="milestone">
✅ Dumbbell incident survived
</div>

<div class="milestone">
✅ Challenge unlocked
</div>

<button onclick="showPage('analysis')">
Continue →
</button>

</div>

</section>

<section id="analysis" class="page">

<div class="card">

<h1>System Analysis</h1>

<div id="analysisText">

Analyzing...

</div>

<div class="progress-container">

<div id="progressBar"></div>

</div>

</div>

</section>

<section id="final" class="page">

<div class="card">

<h1>Choose Your Adventure 😄</h1>

<label>
<input type="radio"
name="meeting"
value="Tea 🍵">
Tea 🍵
</label>

<label>
<input type="radio"
name="meeting"
value="Coffee ☕">
Coffee ☕
</label>

<label>
<input type="radio"
name="meeting"
value="Lunch 🍽️">
Lunch 🍽️
</label>

<label>
<input type="radio"
name="meeting"
value="Dinner 🌙">
Dinner 🌙
</label>

<label>
<input type="radio"
name="meeting"
value="Long Drive 🚗">
Long Drive 🚗
</label>

<br><br>

<input
type="date"
id="meetingDate">

<br><br>

<input
type="time"
id="meetingTime">

<br><br>

<button onclick="submitMission()">

Confirm Mission 🚀

</button>

<div id="response"></div>

</div>

</section>

</div>

<script src="script.js"></script>

</body>

</html>