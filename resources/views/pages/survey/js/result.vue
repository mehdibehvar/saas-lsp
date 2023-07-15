<template>
    <div class="content-parent">
        <div class="content align-items-center text-center active">
            <div class="header mb-2">
                <span class="title">{{ item.payload?.description_text }}</span>
                <p class="paragraph">{{ item.payload?.question_text }}</p>
            </div>
            <template v-for="(candidate,i) in candidateScores">
                <div class="card-checked simple mb-1">
                    <div class="header">
                                            <span style="font-size : 20px;" class="title"><button
                                                class="btn-circle btn-light-primary xs pt-1 m-0 ms-2">{{
                                                    i + 1
                                                }}</button>{{ candidate.title }}</span>
                    </div>
                    <input class="hide" type="radio" v-model="selectedCandidate"
                           name="candidate" :value="candidate.id">
                </div>
            </template>
        </div>
    </div>
</template>
<script>
import {defineComponent} from 'vue'

export default defineComponent({
    name: "result",
    data() {
        return {

        }
    },
    methods: {
        submitCandidate() {
            let self = this;
            self.isLoading = true;
            axios.post(`/form/${self.answersheet_id}/candidate`, {
                selected_candidate: self.selectedCandidate,
            }).then(res => {
                self.isLoading = false;
                self.showType = 'finish';
            }, res => {
                self.isLoading = false;
                this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
            });
        },
    }
})
</script>
<style scoped>

</style>
