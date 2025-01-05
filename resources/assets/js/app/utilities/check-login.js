let instance;

class CheckLogin {
  #isLogin = false;

  constructor() {
    if (instance) {
      throw new Error(
        "Singleton classes can't be instantiated more than once.",
      );
    }
    instance = this;
  }

  getIsLoggedIn() {
    return this.#isLogin;
  }

  setIsLogin(isLogin) {
    this.#isLogin = isLogin;
  }
}

export const checkLogin = Object.freeze(new CheckLogin());
