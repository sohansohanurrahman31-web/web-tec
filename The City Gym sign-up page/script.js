
function toggleButton() {
  let box = document.getElementById("accept");
  document.getElementById("joinBtn").disabled = !box.checked;
}

function setError(id, message) {
  document.getElementById(id).textContent = message;
}

function validateForm() {
  let ids = ["nameError", "ageError", "mobileError", "emailError", "passwordError",
             "confirmError", "planError", "dateError", "timeError",
             "mainTrainerError", "backupTrainerError", "addonsError"];
  let i, ch;

  for (i = 0; i < ids.length; i++) {
    setError(ids[i], "");
  }

  document.getElementById("finalMessage").textContent = "";

  let valid = true;

  let name = document.getElementById("fullName").value.trim();

  if (name.length === 0) {
    setError("nameError", "Your full name is missing.");
    valid = false;
  } else if (name.length < 3) {
    setError("nameError", "Full name is too short (minimum 3 letters).");
    valid = false;
  } else {
    for (i = 0; i < name.length; i++) {
      ch = name.charAt(i);
      let isLetter = (ch >= "A" && ch <= "Z") || (ch >= "a" && ch <= "z");

      if (!isLetter && ch !== " ") {
        setError("nameError", "Digits and symbols are not allowed in the full name.");
        valid = false;
        break;
      }
    }
  }

  let ageText = document.getElementById("age").value.trim();
  let age = Number(ageText);

  if (ageText.length === 0 || isNaN(age) || age < 16 || age > 65) {
    setError("ageError", "Age must be a number from 16 to 65.");
    valid = false;
  }

  let mobile = document.getElementById("mobile").value.trim();
  let mobileOk = true;

  if (mobile.length !== 11) {
    mobileOk = false;
  } else {
    for (i = 0; i < mobile.length; i++) {
      ch = mobile.charAt(i);

      if (ch < "0" || ch > "9") {
        mobileOk = false;
        break;
      }
    }

    if (mobileOk && (mobile.indexOf("01") !== 0 || mobile.charAt(2) < "3")) {
      mobileOk = false;
    }
  }

  if (!mobileOk) {
    setError("mobileError", "Enter a valid mobile number (11 digits, starting with 013 to 019).");
    valid = false;
  }

  let email = document.getElementById("email").value;

  if (email.length === 0) {
    setError("emailError", "Email cannot be left empty.");
    valid = false;
  } else {
    let at = email.indexOf("@");

    if (email.indexOf(" ") !== -1 || at === -1 || at === 0 || email.indexOf(".", at) === -1) {
      setError("emailError", "This email does not look right.");
      valid = false;
    }
  }

  let password = document.getElementById("password").value;

  if (password.length < 8) {
    setError("passwordError", "Use a password of 8 or more characters.");
    valid = false;
  } else {
    let hasCapital = false;
    let hasDigit = false;

    for (i = 0; i < password.length; i++) {
      ch = password.charAt(i);

      if (ch >= "A" && ch <= "Z") {
        hasCapital = true;
      }

      if (ch >= "0" && ch <= "9") {
        hasDigit = true;
      }
    }

    if (!hasCapital || !hasDigit) {
      setError("passwordError", "Password needs at least one capital letter and one digit.");
      valid = false;
    }
  }

  let confirmPw = document.getElementById("confirmPassword").value;

  if (confirmPw !== password) {
    setError("confirmError", "The two passwords are not the same.");
    valid = false;
  }

  let plan = document.getElementById("plan").value;

  if (plan === "") {
    setError("planError", "Please choose a plan.");
    valid = false;
  }

  let startDate = document.getElementById("startDate").value;

  if (startDate === "") {
    setError("dateError", "Please pick a start date.");
    valid = false;
  }

  let radios = document.getElementsByName("workoutTime");
  let timeChosen = false;

  for (i = 0; i < radios.length; i++) {
    if (radios[i].checked) {
      timeChosen = true;
    }
  }

  if (!timeChosen) {
    setError("timeError", "Please choose a workout time.");
    valid = false;
  }

  let main = document.getElementById("mainTrainer").value;
  let backup = document.getElementById("backupTrainer").value;

  if (main === "") {
    setError("mainTrainerError", "Please choose a main trainer.");
    valid = false;
  }

  if (backup === "") {
    setError("backupTrainerError", "Please choose a backup trainer.");
    valid = false;
  } else if (main !== "" && main === backup) {
    setError("backupTrainerError", "Backup trainer must be different from the main trainer.");
    valid = false;
  }

  let addonText = document.getElementById("addons").value.trim();
  let addons = Number(addonText);

  if (addonText.length === 0 || isNaN(addons) || addonText.indexOf(".") !== -1 ||
      addons < 0 || addons > 3) {
    setError("addonsError", "Add-ons must be a whole number from 0 to 3.");
    valid = false;
  }

  if (!valid) {
    return false;
  }

  let planFee = 0;

  if (plan === "Monthly") {
    planFee = 1500;
  } else if (plan === "Quarterly") {
    planFee = 4000;
  } else if (plan === "Yearly") {
    planFee = 14000;
  }

  let total = planFee + addons * 500;

  document.getElementById("finalMessage").textContent =
    "Welcome, " + name + "! Your " + plan + " membership starts on " + startDate +
    ". Total payable: " + total + " Taka.";

  let fields = ["fullName", "age", "mobile", "email", "password", "confirmPassword",
                "startDate", "addons"];

  for (i = 0; i < fields.length; i++) {
    document.getElementById(fields[i]).value = "";
  }

  document.getElementById("plan").selectedIndex = 0;
  document.getElementById("mainTrainer").selectedIndex = 0;
  document.getElementById("backupTrainer").selectedIndex = 0;

  for (i = 0; i < radios.length; i++) {
    radios[i].checked = false;
  }

  document.getElementById("accept").checked = false;
  document.getElementById("joinBtn").disabled = true;

  return false;
}
