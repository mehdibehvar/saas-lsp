class CheckLogin {
    constructor() {
      if (CheckLogin.instance) {
        return CheckLogin.instance;
      }
      this.isLogin = false;
      CheckLogin.instance = this;
    }

    getIsLoggedIn() {
      return this.isLogin;
    }
    setIsLogin(isLogin) {
      this.isLogin = isLogin;
    }
  }


  export const checkLogin = new CheckLogin();

