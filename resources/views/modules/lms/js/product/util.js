export const ProductItemType = Object.freeze({
    Heading: {name: 'Heading', value: 8, to_persian: 'سرتیتر', icon : 'si-align-left-r'},
    Chapter: {name: 'Chapter', value: 1, to_persian: 'سرفصل', icon : 'si-align-left-r'},
    Video: {name: 'Video', value: 2, to_persian: 'ویدیو', icon : 'si-play-circle'},
    Podcast: {name: 'Podcast', value: 3, to_persian: 'صوت', icon : 'si-mic'},
    Text: {name: 'Text', value: 4, to_persian: 'متنی/ترکیبی', icon : 'si-note-text'},
    Quiz: {name: 'Quiz', value: 5, to_persian: 'آزمون', icon : 'si-list-unordered-3'},
    Kata: {name: 'Kata', value: 7, to_persian: 'تمرین', icon : 'si-comment-2-question'},
    Webinar: {name: 'Webinar', value: 6, to_persian: 'وبینار', icon : ''},
    Form: {name: 'Form', value: 9, to_persian: 'فرم', icon : ''},
    Contest: {name: 'Contest', value: 10, to_persian: 'مسابقه', icon : ''},
    Assessment: {name: 'Assessment', value: 11, to_persian: 'ارزیابی', icon : ''},
    Intro: {name: 'Intro', value: 12, to_persian: 'ویدیو معرفی', icon : ''},
    Interview: {name: 'Interview', value: 13, to_persian: 'مصاحبه', icon : ''},
    Event: {name: 'Event', value: 14, to_persian : 'رویداد', icon: 'sm si-calendar-event'},
});

export const ElementAction = Object.freeze({
    Store: {name: 'store', value: 'store', to_persian: 'ایجاد', icon: 'si-plus-square'},
    Update: {name: 'update', value: 'update', to_persian: 'ویرایش', icon: 'si-edit-3'},
});