<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Multi ShopDZ - Formulaire de Commande</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main-container">
  <!-- العمود الأيمن: صورة ووصف المنتج -->
  <div class="product-box">
    <h2 style="color:#007bff;">Multi ShopDZ</h2>
    <img src="photo/1.jpg" alt="Multi ShopDZ">
    <p class="price"><b>3500DA <del><small>4500DA</small></del></b></p>
    <p class="description">
      🌟 منتج رائع وعالي الجودة <br>
      📦 متوفر للتوصيل السريع <br>
      🛡️ ضمان الأصالة والجودة <br>
      🏷️ أفضل سعر في السوق <br>
      ❤️ رضا العملاء مضمون
    </p>
  </div>

  <!-- العمود الأيسر: الاستمارة -->
  <div class="form-box">
    <h1>إتمام الطلب</h1>
    <form id="orderForm">
      <label>الاسم :</label>
      <input type="text" name="name" placeholder="الاسم" required>

      <label>رقم الهاتف :</label>
      <input type="text" name="phone" placeholder="0550123456" pattern="0[0-9]{9}" maxlength="10" required>

      <label>الولاية :</label>
      <select name="state" required>
        <option value="" disabled selected>اختر ولايتك</option>
        <option value="Adrar">Adrar</option>
        <option value="Alger">Alger</option>
        <option value="Oran">Oran</option>
        <option value="Blida">Blida</option>
      </select>

      <label>البلدية :</label>
      <input type="text" name="city" placeholder="البلدية" required>

      <label>العنوان :</label>
      <input type="text" name="address" placeholder="العنوان" required>

      <label>طريقة التوصيل :</label>
      <select name="delivery" required>
        <option value="" disabled selected>اختر طريقة التوصيل</option>
        <option value="الى المنزل">الى المنزل</option>
        <option value="الى المكتب">الى المكتب</option>
      </select>

      <button type="submit">إتمام الطلب</button>
    </form>

    <!-- مكان عرض ملخص الطلب -->
    <div id="orderSummary">
      <h3>✅ تم تسجيل الطلب بنجاح</h3>
      <div id="summaryContent"></div>
    </div>
  </div>
</div>

<script>
// منع إعادة تحميل الصفحة عند الإرسال
document.getElementById('orderForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    fetch('save_order.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.success){
            let summary = `
                <p><b>الاسم:</b> ${data.order.name}</p>
                <p><b>رقم الهاتف:</b> ${data.order.phone}</p>
                <p><b>الولاية:</b> ${data.order.state}</p>
                <p><b>البلدية:</b> ${data.order.city}</p>
                <p><b>العنوان:</b> ${data.order.address}</p>
                <p><b>طريقة التوصيل:</b> ${data.order.delivery}</p>
                <p><b>تاريخ الطلب:</b> ${data.order.date}</p>
            `;
            document.getElementById('summaryContent').innerHTML = summary;
            document.getElementById('orderSummary').style.display = 'block';
            document.getElementById('orderForm').reset();
        } else {
            alert('حدث خطأ، حاول مرة أخرى.');
        }
    })
    .catch(err => console.error(err));
});
</script>

</body>
</html>
