import requestHandler from "../utils/requestHandler.js";

export default class Wordpress {
  static endpoint = "api/wordpress";

  static install(data) {
    return requestHandler(`${Wordpress.endpoint}/install`, {
      method: "POST",
      body: data,
    });
  }
}
