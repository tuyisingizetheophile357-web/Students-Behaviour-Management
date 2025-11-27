


<!DOCTYPE html>
<!-- Added Pre-Form for Student Details Before Main Letter -->
<section class="pre-form" style="border:2px solid #e8eaecff; padding:20px; margin-bottom:25px; border-radius:12px; background:#f0f7ff;">
  <h2 style="text-align:center; color:#003366; margin-bottom:15px;">Student Weekend Assignment Form</h2>

  <label>Student Full Name:</label>
  <input type="text" id="pf_name" placeholder="Amazina y'Umunyeshuri" style="width:100%; padding:8px; margin-bottom:10px;">

  <label>Index Number:</label>
  <input type="text" id="pf_index" placeholder="Indangamuntu ya Kaminuza / Index" style="width:100%; padding:8px; margin-bottom:10px;">

  <label>Class / Level:</label>
  <input type="text" id="pf_level" placeholder="Urwego rw'Umunyeshuri (Level)" style="width:100%; padding:8px; margin-bottom:10px;">

  <label>Trade / Option:</label>
  <input type="text" id="pf_trade" placeholder="Trade / Option y'Umunyeshuri" style="width:100%; padding:8px; margin-bottom:10px;">

  <label>Reason for Weekend Punishment:</label>
  <textarea id="pf_reason" placeholder="Ikosa Umunyeshuri yakoze" style="width:100%; padding:8px; height:90px; margin-bottom:10px;"></textarea>

  <button onclick="fillLetter()" style="padding:10px 20px; background:#003366; color:white; border:none; border-radius:6px; cursor:pointer; font-size:16px;"><a href="official.php">Generate Weekend Letter</a> </button>
</section>

<script>
function fillLetter(){
   document.getElementById('studentName').innerText = document.getElementById('pf_name').value;
   document.getElementById('studentIndex').innerText = document.getElementById('pf_index').value;
   document.getElementById('studentLevel').innerText = document.getElementById('pf_level').value;
   document.getElementById('studentTrade').innerText = document.getElementById('pf_trade').value;
   document.getElementById('reasonText').innerText = document.getElementById('pf_reason').value;

   alert('Letter Successfully Generated! Now Press PRINT.');
}
</script>