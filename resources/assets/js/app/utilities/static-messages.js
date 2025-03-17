export const messages = {
  LOGIN_FIRST: 'ابتدا باید وارد شوید.',
  SELECT_USER: 'لطفا کاربر را انتخاب کنید',
  SOMETHING_WENT_WRONG: 'خطایی رخ داده است.',
  FILL_TITLE_FIRST: 'ابتدا عنوان را وارد کنید',
  CHOOSE_FILE: 'فایل را انتخاب کنید.',
  TRY_AGAIN: 'خطایی رخ داده است، لطفا دوباره امتحان کنید.',
  ERR_NETWORK: 'دسترسی شما به اینترنت برقرار نیست',
};

export const invoiceMessages = {
  DISCOUNT_MIN: 'تخفیف نمی تواند کمتر از 0 تومان باشد',
  DISCOUNT_MAX: (max) => `تخفیف نمی تواند بیش از ${max}تومان باشد`,
  PRODUCT_DUPLICATE: 'محصول قبلا انتخاب شده است',
  CONFIRM_REQUIRED: 'پیش فاکتور را بررسی کرده و از ثبت آن مطمئن شوید',
  SUBMIT_SUCCESS: 'پیش فاکتور با موفقیت ایجاد شد.',
  DISCOUNT_PERCENT_MUST_BE_INT: 'درصد تخفیف نمی‌تواند اعشاری باشد.',
  PRODUCT_ID_MISSING: 'محصول اضافه شده انتخاب نشده است.',
};
