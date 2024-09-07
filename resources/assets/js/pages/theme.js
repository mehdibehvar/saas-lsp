const r = document.querySelector(':root');
const rs = getComputedStyle(r);

$(document).on('change', 'select.option', function () {
  let _this = $(this),
    name = _this.attr('name'),
    color = $(this).val();
  name = name.replace(new RegExp('_', 'g'), '-');
  if (color.includes('--')) {
    color = 'var(' + color + ')';
  }

  _this.parent().find('label:last-child').css('background', color);
  r.style.setProperty('--' + name, color);
});

$(document).on('keyup', 'input.option-text', function () {
  let _this = $(this),
    name = _this.attr('name'),
    value = $(this).val();
  name = name.replace(new RegExp('_', 'g'), '-');

  r.style.setProperty('--' + name, value);
});

export const mixColors = (color1, color2, weight = 50) => {
  // تبدیل کد هگزادسیمال به عدد دهدهی
  const hexToDecimal = (hex) => parseInt(hex, 16);

  // تبدیل عدد دهدهی به کد هگزادسیمال
  const decimalToHex = (decimal) => decimal.toString(16).padStart(2, '0');

  // استخراج مقادیر RGB از رشته هگزادسیمال
  const extractRGB = (color) => [
    hexToDecimal(color.substr(0, 2)), // قرمز
    hexToDecimal(color.substr(2, 2)), // سبز
    hexToDecimal(color.substr(4, 2)), // آبی
  ];

  // دریافت مقادیر RGB برای هر دو رنگ
  const [r1, g1, b1] = extractRGB(color1);
  const [r2, g2, b2] = extractRGB(color2);

  // محاسبه مقدار ترکیبی برای هر کانال رنگ
  const mixChannel = (channel1, channel2) =>
    Math.floor(channel2 + (channel1 - channel2) * (weight / 100));

  // محاسبه مقادیر ترکیبی برای قرمز، سبز و آبی
  const mixedRed = decimalToHex(mixChannel(r1, r2));
  const mixedGreen = decimalToHex(mixChannel(g1, g2));
  const mixedBlue = decimalToHex(mixChannel(b1, b2));

  // بازگرداندن رنگ ترکیبی به صورت رشته هگزادسیمال
  return `#${mixedRed}${mixedGreen}${mixedBlue}`;
};

export const setColor = function (name, color) {
  let white = 'ffffff';
  let code = color.replace('#', '');

  setCSSVariable(name, color);
  setMixedColors(name, code, white);
  updateInputValues(name, code, white);
};

function setCSSVariable(name, color) {
  r.style.setProperty('--' + name, color);
}

function setMixedColors(name, code, white) {
  const percentages = [
    90, 85, 70, 60, 50, 40, 30, 20, 15, 13, 10, 7, 5, 3, 2, 1,
  ];

  percentages.forEach((percentage) => {
    const mixedColor = mixColors(code, white, percentage);
    setCSSVariable(name + '-' + percentage, mixedColor);
  });
}

function updateInputValues(name, code, white) {
  const percentages = [
    90, 85, 70, 60, 50, 40, 30, 20, 15, 13, 10, 7, 5, 3, 2, 1,
  ];

  percentages.forEach((percentage) => {
    const mixedColor = mixColors(code, white, percentage);
    $('input[name=' + name + '_' + percentage + ']').val(mixedColor);
  });
}

window.setColor = setColor;
