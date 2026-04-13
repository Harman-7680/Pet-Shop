function check() {
  var name = document.getElementById("name").value;
  var email = document.getElementById("email").value;
  var password = document.getElementById("password").value;

  // name validation
  if (name == "") {
    alert("Name must be filled");
    return false;
  } else if (/[0-9]/.test(name)) {
    alert("Please enter a valid name");
    return false;
  } else if (/^[0-9]$/.test(name)) {
    alert("Please enter a valid name");
    return false;
  }

  // email validation
  if (email == "") {
    alert("Email must be filled");
    return false;
  } else if (!/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/.test(email)) {
    alert("Please enter a valid email address");
    return false;
  }

  // password validation
  if (password == "") {
    alert("Password must be filled");
    return false;
  } else if (password.length < 6) {
    alert("Password must be at least 6 characters long");
    return false;
  }
  return true;
}
