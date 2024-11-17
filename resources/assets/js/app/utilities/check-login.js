
class CheckLogin {
    static #instance = null;// Private property
    constructor() {
      if (CheckLogin.#instance) {
        throw new Error("Singleton classes can't be instantiated more than once.")
      }
      this.isLogin = false;
      CheckLogin.#instance = this;
    }

    getIsLoggedIn() {
      return this.isLogin;
    }
    setIsLogin(isLogin) {
      this.isLogin = isLogin;
    }
  }


  export const checkLogin =  Object.freeze(new CheckLogin());

