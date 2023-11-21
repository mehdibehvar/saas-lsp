import FileUploader from './uploader.js';
import {storage_action_url} from './uploader.js';

export default class Attachment {
    constructor(form, fileName) {
        const _this = this;
        this.form = form;
        this.fileName = fileName;
        this.ID = this.generateID();
        this.uploader = new FileUploader();
        // this.onStart = this.onStart.bind(this);
        // this.onFinish = this.onFinish.bind(this);
        this.onProgress = this.onProgress.bind(this);
        // this.onSuccess = this.onSuccess.bind(this);
        // this.onError = this.onError.bind(this);
        // this.uploader.startHandler = this.onStart;
        // this.uploader.finishHandler = this.onFinish;
        this.uploader.progressHandler = this.onProgress;
        // this.uploader.successHandler = this.onSuccess;
        // this.uploader.errorHandler = this.onError;
        this.progressBar = null;
        this.progressBarPercent = null;
    }

    generateID() {
        return (Math.random() + 1).toString(36).substring(5);
    }

    generateProgressBar() {
        return `<div class="upload-progress ${this.fileName}"><div id="progress_bar_percent_${this.ID}" class="progress-percent"></div>
        <div id="progress_bar_${this.ID}"  class="progress"><div class="progress-bar"></div></div></div>`;
    }

    appendProgressBar() {
        const inputFile = this.form.find('input[name=' + this.fileName + "]");
        inputFile.after(this.generateProgressBar());
        this.progressBar = this.form.find(`#progress_bar_${this.ID} .progress-bar`);
        this.progressBarPercent = this.form.find(`#progress_bar_percent_${this.ID}`);
    }

    onStart(callback) {
        this.uploader.startHandler = callback;
    }

    onFinish(callback) {
        this.uploader.finishHandler = callback;
    }

    onProgress(evt) {
        if (evt.lengthComputable) {
            const progress = Math.ceil((evt.loaded / evt.total) * 100)
            this.updateProgressBar(progress)
        }
    }

    onSuccess(callback) {
        // this.progressBar.text('در حال ذخیره سازی ...')
        this.uploader.successHandler = callback;
    }

    onError(callback) {
        this.uploader.errorHandler = callback;
    }

    updateProgressBar(progress) {
        this.progressBar.css('width', `${progress}%`)
        this.progressBarPercent.text(`${progress}%`);
    }

    upload(file) {
        this.appendProgressBar();
        this.uploader.upload(storage_action_url(), file, this.form);
    }
}
