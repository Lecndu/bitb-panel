import Auth from "./services/Auth.js";
import Form from "./utils/Form.js";

document.addEventListener("DOMContentLoaded", () => {
  console.log("DOM loaded");

  const loginForm = document.querySelector("#login-form");
  const LoginFormManager = new Form(loginForm, Auth.login, {
    loading: true,
  });
});
