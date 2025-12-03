// Function to Download Image
function downloadImage(imageUrl) {
  const downloadLink = document.createElement("a");
  downloadLink.href = imageUrl;
  downloadLink.download = "chat_image";
  downloadLink.click();
}

// Select Chat Form Elements
const form = document.querySelector(".typing-area"),
  incoming_id = form.querySelector(".incoming_id").value,
  inputField = form.querySelector(".input-field"),
  fileField = form.querySelector(".image-field"),
  sendBtn = form.querySelector("button"),
  chatBox = document.querySelector(".chat-box");

form.onsubmit = (e) => {
  e.preventDefault();
};

inputField.onkeyup = () => {
  checkFormValidity();
};

fileField.onchange = () => {
  checkFormValidity();
};

sendBtn.onclick = () => {
  sendFormData();
};

function checkFormValidity() {
  if (inputField.value.trim() !== "" || fileField.files.length > 0) {
    sendBtn.classList.add("active");
  } else {
    sendBtn.classList.remove("active");
  }
}

function sendFormData() {
  let xhr = new XMLHttpRequest();
  xhr.open("POST", "php/insert-chat.php", true);
  xhr.onload = () => {
    if (xhr.readyState === XMLHttpRequest.DONE) {
      if (xhr.status === 200) {
        inputField.value = "";
        fileField.value = "";
        sendBtn.classList.remove("active");
        scrollToBottom();
      }
    }
  };
  let formData = new FormData(form);
  xhr.send(formData);
}

chatBox.onmouseenter = () => {
  chatBox.classList.add("active");
};

chatBox.onmouseleave = () => {
  chatBox.classList.remove("active");
};

// Load Chat Messages Every 500ms
setInterval(() => {
  let xhr = new XMLHttpRequest();
  xhr.open("POST", "php/get-chat.php", true);
  xhr.onload = () => {
    if (xhr.readyState === XMLHttpRequest.DONE) {
      if (xhr.status === 200) {
        chatBox.innerHTML = xhr.response;
        if (!chatBox.classList.contains("active")) {
          scrollToBottom();
        }
      }
    }
  };
  xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
  xhr.send("incoming_id=" + incoming_id);
}, 500);

function scrollToBottom() {
  chatBox.scrollTop = chatBox.scrollHeight;
}

// Show Download Icon Only When Image is Clicked
document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll(".img-container img").forEach((img) => {
    img.addEventListener("click", function () {
      let imgContainer = this.parentElement;
      
      // Remove 'show-download' class from all other images
      document.querySelectorAll(".img-container").forEach((container) => {
        if (container !== imgContainer) {
          container.classList.remove("show-download");
        }
      });

      // Toggle 'show-download' class on the clicked image
      imgContainer.classList.toggle("show-download");
    });
  });
});
document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".chat .img-container img").forEach((img) => {
    img.addEventListener("click", function () {
      let parentContainer = this.parentElement;

      // Hide download icon from all images first
      document.querySelectorAll(".chat .img-container").forEach((container) => {
        container.classList.remove("active");
      });

      // Show download icon only for the clicked image
      parentContainer.classList.add("active");
    });
  });
});
// Function to Download Image
function downloadImage(imageUrl) {
  const downloadLink = document.createElement("a");
  downloadLink.href = imageUrl;
  downloadLink.download = "chat_image";
  downloadLink.click();
}

// Function to View Image in Original Size
function viewImage(imageUrl) {
  const imgWindow = window.open(imageUrl, "_blank");
  imgWindow.focus();
}
