<script setup>
import { ref, watch, computed, onMounted } from 'vue'
import Cookies from 'js-cookie';
const isParticipated = ref(false);
const prize = ref('');
const result = ref(null);
const selectedIndex = ref(null);
const rolling = ref(false);
const freeze = ref(false);
const wheelDeg = ref(0);
const prizeNumber = ref(7);
const maxPrizeNumber = ref(8);
const prizeListOrigin = ref([
    {
        icon: "https://picsum.photos/40?random=1",
        name: "کیک تولد",

    },
    {
        icon: "https://picsum.photos/40?random=6",
        name: "پوچ"
    },
    {
        icon: "https://picsum.photos/40?random=2",
        name: " بی نهایت در یک"
    },
    {
        icon: "https://picsum.photos/40?random=3",
        name: "فوندانت پیشرفته"
    },
    {
        icon: "https://picsum.photos/40?random=6",
        name: "پوچ"
    },
    {
        icon: "https://picsum.photos/40?random=4",
        name: "۲۰۰ هزارتومان"
    },
    {
        icon: "https://picsum.photos/40?random=5",
        name: "موچی",
        accepted: true

    },
    {
        icon: "https://picsum.photos/40?random=6",
        name: "رول باقلوا"
    }
]);
const lottorySlug = ref('madamcake');

const prizeList = computed(() => {
    return prizeListOrigin.value;
})
const acceptedIndex = computed(() => {
    return prizeListOrigin.value.findIndex((item) => item.accepted);
})
const checkParticipated = computed(() => {
    const userLottoryCookie = Cookies.get('userLottory') ? JSON.parse(Cookies.get('userLottory')) : null;
    return (userLottoryCookie && userLottoryCookie.lottorySlug == lottorySlug.value) ? userLottoryCookie.participated : false;
})
const onClickRotate = () => {
    selectedIndex.value = null;
    if (rolling.value) {
        return;
    }
    if (isParticipated.value) {
        toast(`شما قبلا در این قرعه کشی شرکت نموداید و جایزه شما (${prize.value}) بوده است.`)
        return
    }
    // result.value = Math.floor(Math.random() * prizeList.value.length);
    result.value = acceptedIndex.value;
    roll(result.value);
},
    roll = (result) => {
        rolling.value = true;
        wheelDeg.value = wheelDeg.value - wheelDeg.value % 360 + 6 * 360 + (360 - 360 / prizeList.value.length * result);
        setTimeout(() => {
            rolling.value = false;
            prize.value = prizeList.value[result].name;
            selectedIndex.value = result;
            isParticipated.value = true;
            Cookies.set('userLottory', JSON.stringify({
                prizeName: prize.value,
                lottorySlug: lottorySlug.value,
                participated: true
            }))
        }, 4000);
    };
watch(prizeNumber, () => {
    freeze.value = true;
    wheelDeg.value = 0;
    setTimeout(() => {
        freeze.value = false;
    }, 0);

})
onMounted(() => {
    const url = new URL(window.location.href);
    const parts = url.pathname.split('/');
    const slug = parts[parts.length - 1];
    lottorySlug.value = slug;
    isParticipated.value = checkParticipated.value;
    prize.value = Cookies.get('userLottory') ? JSON.parse(Cookies.get('userLottory')).prizeName : '';

})
</script>

<template>
    <main class="lottory-container">
        <div class="header">
            <h3>گردونه شانس</h3>
        </div>
        <!-- <div class="setting">
            <span>تعداد جوایز: {{ prizeNumber }}</span>
            <button type="button" @click="!rolling && prizeNumber < maxPrizeNumber && (prizeNumber++)"
                :disabled="rolling || prizeNumber === maxPrizeNumber">افزایش</button>
            <button type="button" @click="!rolling && prizeNumber > 2 && (prizeNumber--)"
                :disabled="rolling || prizeNumber === 2">کاهش</button>
        </div> -->
        <div class="wheel-wrapper">
            <div class="wheel-pointer" @click="onClickRotate">
                شروع
            </div>
            <div class="wheel-bg" :class="{ freeze: freeze }" :style="`transform: rotate(${wheelDeg}deg)`">
                <div class="prize-list">
                    <div class="prize-item-wrapper" v-for="(item, index) in prizeList" :key="index">
                        <div class="prize-item" :class="[index === selectedIndex ? 'selected' : 'not-selected']"
                            :style="`transform: rotate(${(360 / prizeList.length) * index}deg)`">
                            <div class="prize-name">
                                <span class="text"> {{ item.name }}</span>
                            </div>
                            <div class="prize-icon">
                                <img class="" :src="item.icon">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div>
            <div v-if="isParticipated" class="display-result">
                <span class="title">جایزه شما:</span>
                <span class="text">{{ prize }}</span>
            </div>
            <div v-else class="display-result">
                <span class="title">با زدن دکمه شروع در بخت آزمایی شرکت کن.</span>
            </div>
        </div>
    </main>
</template>

<style scoped lang="scss">
.lottory-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 32px;
    width: 100%;
    padding: 48px;
    background: var(--primary-50);

    .setting {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .wheel-wrapper {
        width: 400px;
        height: 400px;
        position: relative;

        .wheel-pointer {
            width: 60px;
            height: 60px;
            border-radius: 1000px;
            background: var(--success-90);
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            line-height: 60px;
            z-index: 10;
            cursor: pointer;

            &::after {
                content: "";
                position: absolute;
                top: -32px;
                left: 50%;
                border-width: 0 8px 40px;
                border-style: solid;
                border-color: transparent transparent var(--success-90);
                transform: translateX(-50%);
            }
        }

        .wheel-bg {
            width: 100%;
            height: 100%;
            border-radius: 1000px;
            overflow: hidden;
            transition: transform 4s ease-in-out;
            background: var(--primary);

            &.freeze {
                transition: none;
                background: red;
            }

            .prize-list {
                width: 100%;
                height: 100%;
                position: relative;
                text-align: center;
            }

            .prize-item-wrapper {
                position: absolute;
                top: 0;
                left: 50%;
                transform: translateX(-50%);
                width: 200px;
                height: 200px;

                .prize-item {
                    position: relative;
                    width: 100%;
                    height: 100%;
                    transform-origin: bottom;

                    &::after {
                        content: "";
                        position: absolute;
                        top: 0;
                        bottom: 0;
                        border-width: 10px 2px 150px;
                        border-style: solid;
                        border-color: transparent transparent var(--secondary-90);
                        transform: translateX(52%);
                    }

                    .prize-name {
                        padding: 16px 0;

                        .text {
                            transition: all 0.4s ease-in-out;
                            border: none;
                            text-align: center;
                        }
                    }

                    .prize-icon {
                        width: fit-content;
                        margin: auto;
                        border-radius: 5px;
                        overflow: hidden;
                    }

                    &.selected {
                        .prize-name {
                            .text {
                                padding: 10px;
                                background: var(--success-90);
                                color: var(--pink);
                                font-weight: 900;
                                border-radius: 50%;

                            }
                        }
                    }
                }
            }
        }
    }

    .display-result {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 24px;
        gap: 12px;

        .title {
            font-weight: 600;
        }

        .text {
            color: var(--pink);
            font-size: 18px;
            font-weight: 600;
        }
    }
}
</style>