╔══════════════════════════════════════════════════════════════╗
║         ROLLS-ROYCE QUOTATION SYSTEM - SIMPLE VERSION        ║
║                    Real Email Implementation                  ║
╚══════════════════════════════════════════════════════════════╝

✅ WHAT'S DONE:
---------------
✓ Removed all complicated files
✓ Created ONE simple PHP file (send_quote.php)
✓ Updated showroom.html to use it
✓ Works with your existing database (rollsroyce_db)


📁 FILES (Only 3 important ones!):
-----------------------------------
1. showroom.html     → Your website (UPDATED ✅)
2. send_quote.php    → Sends real emails (NEW ✅)
3. database.php      → Your existing database file (unchanged)


🚀 HOW TO USE:
--------------
1. Configure email (see SETUP.txt) - 5 minutes
2. Test email: http://localhost/webtech%20-%20Copy/test.php
3. Use system: http://localhost/webtech%20-%20Copy/showroom.html


📧 HOW IT WORKS:
----------------
User fills form → JavaScript sends to send_quote.php → PHP sends email → Done!

Simple as that!


🔧 QUICK EMAIL SETUP:
---------------------
Edit these 2 files:
1. C:\xampp\php\php.ini
2. C:\xampp\sendmail\sendmail.ini

Put your Gmail credentials, restart Apache, done!

Full instructions in: SETUP.txt


🧪 TEST FIRST:
--------------
Before testing the full system, test email:
→ Open: http://localhost/webtech%20-%20Copy/test.php
→ It will send a test email to: 71762305054@cit.edu.in
→ Check your inbox!


💾 DATABASE:
------------
Your database (rollsroyce_db) already has:
- configurations table ✓
- quotes table ✓

The system will automatically save quotes there.


❓ TROUBLESHOOTING:
-------------------
Email not working?
→ Check: C:\xampp\sendmail\error.log
→ Make sure Apache is restarted after config changes
→ Check spam folder
→ Verify Gmail App Password is correct


═══════════════════════════════════════════════════════════════
  THAT'S IT! NO MORE COMPLICATED STUFF!
═══════════════════════════════════════════════════════════════
