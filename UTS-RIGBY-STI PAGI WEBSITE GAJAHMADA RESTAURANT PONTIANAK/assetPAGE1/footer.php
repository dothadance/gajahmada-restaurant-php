  <script>
  function sendToWA() {
    const name = document.getElementById('res-name').value.trim();
    const phone = document.getElementById('res-phone').value.trim();
    const date = document.getElementById('res-date').value;
    const time = document.getElementById('res-time').value;
    const guests = document.getElementById('res-guests').value;
    const occasion = document.getElementById('res-occasion').value;
    const notes = document.getElementById('res-notes').value.trim();

    if (!name || !phone || !date || !time || !guests) {
      alert('Please fill in all required fields (Name, Phone, Date, Time, Guests).');
      return;
    }

    const d = new Date(date);
    const formattedDate = d.toLocaleDateString('en-GB', { weekday:'long', year:'numeric', month:'long', day:'numeric' });
    const [h, m] = time.split(':');
    const hr = parseInt(h);
    const formattedTime = `${hr > 12 ? hr - 12 : hr || 12}:${m} ${hr >= 12 ? 'PM' : 'AM'}`;

    let msg = `Hello! I'd like to make a reservation.\n\n`;
    msg += `👤 Name: ${name}\n`;
    msg += `📞 Phone: ${phone}\n`;
    msg += `📅 Date: ${formattedDate}\n`;
    msg += `🕐 Time: ${formattedTime}\n`;
    msg += `👥 Guests: ${guests}\n`;
    if (occasion) msg += `🎉 Occasion: ${occasion}\n`;
    if (notes) msg += `📝 Notes: ${notes}\n`;
    msg += `\nLooking forward to hearing from you!`;

    window.open(`https://wa.me/628115631222?text=${encodeURIComponent(msg)}`, '_blank');
  }
  </script>

  <script src="js/page1js.js"></script>
</body>
</html>
