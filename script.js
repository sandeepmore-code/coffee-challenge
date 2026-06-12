function showPage(pageId){

document.querySelectorAll('.page')
.forEach(page=>{
page.classList.remove('active');
});

document
.getElementById(pageId)
.classList.add('active');

if(pageId === 'analysis'){
startAnalysis();
}

}

function startAnalysis(){

const progressBar =
document.getElementById('progressBar');

const analysisText =
document.getElementById('analysisText');

let width = 0;

let interval =
setInterval(()=>{

width += 20;

progressBar.style.width =
width + '%';

if(width >= 100){

clearInterval(interval);

analysisText.innerHTML =

`
<h2>MATCH FOUND ✅</h2>

<p>
Danger Level:
LOW 😄
</p>

<p>
Continue conversation
outside gym premises.
</p>

<button
onclick="showPage('final')">

View Recommendation

</button>
`;

}

},1000);

}

function submitMission(){

const selected =
document.querySelector(
'input[name="meeting"]:checked'
);

if(!selected){

alert(
"Please choose an option 😄"
);

return;
}

const meetingDate =
document
.getElementById(
'meetingDate'
).value;

const meetingTime =
document
.getElementById(
'meetingTime'
).value;

let formData =
new FormData();

formData.append(
'meeting_type',
selected.value
);

formData.append(
'meeting_date',
meetingDate
);

formData.append(
'meeting_time',
meetingTime
);

fetch(
'save_response.php',
{
method:'POST',
body:formData
}
)

.then(response =>
response.text()
)

.then(data=>{

document
.getElementById(
'response'
).innerHTML =

`
<h2>
Thank You ❤️
</h2>

<p>
Mission Response Received
</p>

<p>
Welcome Agent Harshada 😄
</p>
`;

});

}