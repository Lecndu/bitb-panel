import requestHandler from "../utils/requestHandler.js";

export default class Auth {
  static endpoint = "api/auth";

  static login(data) {
    return requestHandler(`${Auth.endpoint}/login`, {
      method: "POST",
      body: data,
    });
  }
}
