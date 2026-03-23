
function toMenu() {
  let menu = document.querySelector(".menu-burger");
  let div = document.querySelector(".needMargin");
  if (menu.classList.contains("active")) {
    menu.classList.remove("active");
    div.style.marginTop = "0px";
  } else {
    menu.classList.add("active");
    div.style.marginTop = "20px";
  }
}


document.querySelectorAll(".validation-form").forEach((form) => {
  form.addEventListener("submit", function (event) {
    let valid = true;

    form.querySelectorAll(".error").forEach(function (error) {
      error.textContent = "";
    });

    form.querySelectorAll("input, textarea").forEach((input) => {
      const name = input.name;
      const value = input.value;

      if (input.hasAttribute("required") && !value) {
        form.querySelector(
          `.error[data-error-for="${name}"]`
        ).textContent = `${name} обязательно.`;
        valid = false;
      }

      if (input.type === "email" && value) {
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(value)) {
          form.querySelector(`.error[data-error-for="${name}"]`).textContent =
            "Некорректный адрес электронной почты.";
          valid = false;
        }
      }

      if (input.tagName === "TEXTAREA" && value.length < 10) {
        form.querySelector(`.error[data-error-for="${name}"]`).textContent =
          "Сообщение должно содержать не менее 10 символов.";
        valid = false;
      }
    });

    if (!valid) {
      event.preventDefault();
    }
  });
});
const phoneInput = document.getElementById("phoneVal");

phoneInput.addEventListener("input", function (e) {
  // Удаляем все нецифровые символы
  let value = this.value.replace(/\D/g, "");

  // Форматируем номер телефона
  let formattedValue = "+7 ";
  if (value.length > 1) {
    formattedValue += "(" + value.substring(1, 4);
  }
  if (value.length >= 4) {
    formattedValue += ") " + value.substring(4, 7);
  }
  if (value.length >= 7) {
    formattedValue += "-" + value.substring(7, 9);
  }
  if (value.length >= 9) {
    formattedValue += "-" + value.substring(9, 11);
  }

  this.value = formattedValue;
});
