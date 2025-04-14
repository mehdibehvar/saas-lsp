let templates = [];

templates['default'] = {
  selection: undefined,
  template: undefined,
  getResults: function (data) {
    return {
      results: data.map((item) => {
        return {
          id: item.key,
          text: item.value,
        };
      }),
    };
  },
};

templates['default-v3'] = {
  selection: undefined,
  template: undefined,
  getResults: function (response) {
    const data = response.data || {};
    return {
      results: Object.entries(data).map(([key, value]) => {
        return {
          id: key,
          text: value,
        };
      }),
    };
  },
};

templates['users'] = {
  selection: function (data) {
    if (data.text) {
      return data.text;
    }

    if (data.displayName == undefined) {
      return '';
    }

    let avatar =
      data.avatarUrl != undefined
        ? '<img class="avatar" src="' + data.avatarUrl + '" /> '
        : '';
    return (
      '<span class="select2-custom-option">' +
      avatar +
      data.displayName +
      '</span>'
    );
  },
  template: function (data) {
    let avatar =
      data.avatarUrl != undefined
        ? '<img class="avatar" src="' + data.avatarUrl + '" /> '
        : '';
    const mobile = data.mobile ? data.mobile : 'ندارد';
    const email = data.email ? data.email : 'ندارد';
    return `<div class="select2-template users-template">
           <div class="header">
               <span class="select2-custom-option"> ${avatar} ${data.displayName} </span>
               <span class="text"> <i class="si-smartphone-r icon"></i>${mobile}</span>
           </div>
            <div class="email-section">
              <i class="si-email-r icon"></i>
              <span class="text">${email}</span>
            </div>
        </div>`;
  },
  getResults: function (data) {
    return {
      results: data.map((item) => {
        return {
          id: item.id,
          avatarUrl: item.avatar_image_url,
          displayName: item.display_name,
          mobile: item.mobile,
          email: item.email,
        };
      }),
    };
  },
};

templates['simple-users'] = {
  selection: templates['users']['selection'],
  template: function (data) {
    let avatar =
      data.avatarUrl != undefined
        ? '<img class="avatar" src="' + data.avatarUrl + '" /> '
        : '';

    return (
      '<div class="select2-custom-option">' +
      avatar +
      data.displayName +
      '</div>'
    );
  },
  getResults: templates['users']['getResults'],
};

templates['categories'] = {
  selection: undefined,
  template: undefined,
  getResults: function (data) {
    if (data.length == 0) {
      var startButton = document.getElementById('start');
      $('#create-category').css('display', 'inline-flex');
      startButton.style.display = 'none';
    }
    return {
      results: data.map((item) => {
        return {
          id: item.id,
          text: item.id + ' > ' + item.name_fa,
        };
      }),
    };
  },
};

templates['persona'] = {
  selection: function (data) {
    if (data.text) {
      return data.text;
    }
    if (data.name == undefined) {
      return '';
    }
    let avatar =
      data.storage_image != undefined
        ? '<img class="avatar" src="' + data.storage_image + '" /> '
        : '';
    return (
      '<span class="select2-custom-option">' + avatar + data.name + '</span>'
    );
  },
  template: function (data) {
    let avatar =
      data.storage_image != undefined
        ? '<img class="avatar" src="' + data.storage_image + '" /> '
        : '';
    return `<div class="select2-template users-template">
           <div class="header">
               <span class="select2-custom-option"> ${avatar} ${data.name} </span>
           </div>
        </div>`;
  },
  getResults: function (data) {
    return {
      results: data.map((item) => {
        return {
          id: item.id,
          image: item.image,
          storage_image: item.storage_image,
          name: item.name,
        };
      }),
    };
  },
};

templates['with-icon'] = {
  selection: function (data) {
    return `<div class='select2-template with-icon selected'><i class='icon ${data.class}'></i><span class='title'> ${data.title}</span> </div>`;
  },
  template: function (data) {
    return `<div class='select2-template with-icon'> <i class='icon ${data.class}'></i><span class='title'> ${data.title}</span></div>`;
  },
  getResults: function (data) {
    return {
      results: data.map((item) => {
        return {
          id: item.icon
            ? item.icon + '_' + item.title + '_' + item.url
            : item.class,
          title: item.title ? item.title : item.class,
          class: item.icon ? item.icon : item.class,
        };
      }),
    };
  },
};

templates['enrollment'] = {
  selection: function (data) {
    let avatar =
        data.avatarUrl != undefined
            ? '<img class="avatar" src="' + data.avatarUrl + '" /> '
            : '';
    const fullName = data.fullName ? data.fullName : 'ندارد';
    const mobile = data.mobile ? data.mobile : 'ندارد';
    const email = data.email ? data.email : 'ندارد';
    const entityTitle = data.entityTitle ? data.entityTitle : 'ندارد';
    return (`<span class="select2-custom-option">${avatar} - ${fullName} - ${mobile} - ${email} - ${entityTitle}</span>`);
  },
  template: function (data) {
    let avatar =
        data.avatarUrl != undefined
            ? '<img class="avatar" src="' + data.avatarUrl + '" /> '
            : '';
    const mobile = data.mobile ? data.mobile : 'ندارد';
    const email = data.email ? data.email : 'ندارد';
    const entityTitle = data.entityTitle ? data.entityTitle : 'ندارد';
    return `<div class="select2-template users-template">
           <div class="header">
               <span class="select2-custom-option"> ${avatar} ${data.fullName} </span>
               <span class="text"> <i class="si-smartphone-r icon"></i>${mobile}</span>
           </div>
            <div class="email-section">
              <i class="si-email-r icon"></i>
              <span class="text">${email}</span>
            </div>
            <div class="email-section">
              <i class="si-video-library-r icon"></i>
              <span class="text">${entityTitle}</span>
            </div>
        </div>`;
  },
  getResults: function (data) {
    return {
      results: data.map((item) => {
        return {
          id: item.id,
          avatarUrl: item.user.avatar_image_url,
          fullName: item.user.full_name,
          mobile: item.user.mobile,
          email: item.user.email,
          entityTitle: item.entity.title,
          durationHours: item.entity.duration_hours,
        };
      }),
    };
  },
};

templates['lms-products'] = {
  selection: function (data) {
    return `<span class="select2-custom-option"> ${data.type} > ${data.title} </span>`;
  },
  template: function (data) {
    return `<span class="select2-custom-option"> ${data.type} > ${data.title} </span>`;
  },
  getResults: function (data) {
    return {
      results: data.map((item) => {
        return {
          id: item.id,
          title: item.title,
          type: 'دوره آموزشی',
          durationHours: item.duration_hours,
        };
      }),
    };
  },
};

export default templates;
