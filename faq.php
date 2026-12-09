<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Women Shopping Bags</title>
    <style>
        .body{
            background-color: #CFB8A8;
        }
        .faq-heading {
  font-family: Arial, Helvetica, sans-serif;   
  font-weight: 400;
  font-size: 19px;
  text-indent: 20px;
  color: #333;
  padding: 0;
}

.faq-text {
  font-family: Open Sans;   
  font-weight: 400;
  color: #444141;
  width:100%;
  padding-left:20px;
  margin-bottom:30px;
}

.faq {
  width: 1000px;
  margin: 0 auto;
  border-radius: 4px;
  position: relative;
  border: 1px solid #E1E1E1;
}
.faq label {
  display: block;
  position: relative;
  overflow: hidden;
  cursor: pointer;
  height: 56px;
  padding-top:1px;
 
  background-color: #FAFAFA;
  border-bottom: 1px solid #E1E1E1;
}

.faq input[type="checkbox"] {
  display: none;
}

.faq .faq-arrow {
  width: 5px;
  height: 5px;
  border-top: 2px solid rgba(0, 0, 0, 0.33);
  border-right: 2px solid rgba(0, 0, 0, 0.33);
  float: right;
  position: relative;
  top: -30px;
  right: 27px;
}
  
 .faq input[type="checkbox"]:checked + label {
  display: block;
  background: rgba(255,255,255,255) !important;
  color: #4f7351;
  height: 225px;
  transition: height 0.8s;
 }

 .faq input[type='checkbox']:not(:checked) + label {
  display: block;
  transition: height 0.8s;
  height: 60px;
}


    </style>
</head>
<body>
    <?php include 'header.php'; ?>
<blockquote class="blockquote text-center" style="background-color: #D6AF9E; height: 120px; 
width: 100%; margin-left: 0;">
    <p class="mb-0" style="font-size: 60px; text-align: center; padding-top: 20px;">Frequently Asked Questions(FAQs)</p>
  </blockquote>

  <div class='faq'>
    <input id='faq-a' type='checkbox'>
    <label for='faq-a'>
      <p class="faq-heading">What materials used?</p>
      <div class='faq-arrow'></div>
        <p class="faq-text">All our products are made up of 100% vegan leather and handcrafted Indian fabrics such as Ikat, Jute Khadi, etc..</p>
    </label>
    <input id='faq-b' type='checkbox'>
    <label for='faq-b'>
      <p class="faq-heading">What do you mean by Henal bags are water resistant?</p>
      <div class='faq-arrow'></div>
        <p class="faq-text">Water resistant means the bag has an inner lining which helps slow down the penetration of
          the water inside the bag, thus saving the items inside the bag from getting wet. The bag can 
          withstand slight rains and can hold water from seeping in for some time, but prolonged exposure 
          to rain or water will result in water getting inside the bag.</p>
    </label>
    <input id='faq-c' type='checkbox'>
    <label for='faq-c'>
      <p class="faq-heading">What is the weight of bags?</p>
      <div class='faq-arrow'></div>
        <p class="faq-text">The approx weight of a bag is 900 grams.</p>
    </label>
    <input id='faq-d' type='checkbox'>
    <label for='faq-d'>
      <p class="faq-heading">Are the bags washable?</p>
      <div class='faq-arrow'></div>
        <p class="faq-text">In case of light strains, you can clean the fabric part by taking a wet cloth and wiping
          the fabric. For the vegan leather part, wipe the strain off using cotton soaked in any oil,
           like coconut oil. Do not clean the fabric with oil or any other chemical. </p>
    </label>
    <input id='faq-e' type='checkbox'>
    <label for='faq-e'>
      <p class="faq-heading">What laptop size fits in Backpacks and women's tote bag?</p>
      <div class='faq-arrow'></div>
        <p class="faq-text">It can hold all laptops of sizes from 11 inches to 13 inches.</p>
    </label>
     </div><br><br>
     <?php include 'footer.php'; ?>
</body>
</html>