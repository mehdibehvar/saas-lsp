<script setup>
import { ref, watch, computed, onMounted, onUnmounted } from 'vue'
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
        icon: "https://s.madamcakes.com/s/2024/02/1-GQs0.jpg",
        name: "شیرینی نوروز ایرانه",

    },
    {
        icon: "https://s.madamcakes.com/s/2023/11/چیز-کیک-انار-rr6B.png",
        name: "چیز کیک انار"
    },
    {
        icon: "https://s.madamcakes.com/s/2023/11/فیلینگ-مدرن-HHsY.png",
        name: "فیلینگ مدرن"
    },
    {
        icon: "https://s.madamcakes.com/s/2023/11/موچی-مادام-کیک-2-scaled-ClUs.png",
        name: "موچی"
    },
    {
        icon: "https://s.madamcakes.com/s/2023/11/فوندانت-پیشرفته-Jw7F.png",
        name: "فوندانت پیشرفته"
    },
    {
        icon: "https://s.madamcakes.com/s/2023/11/تاپر-سازی-پایه-7dbK.png",
        name: "عروسک سازی پایه"
    },
    {
        icon: "https://s.madamcakes.com/s/2024/02/dsc03637-il7U.jpg",
        name: "دوره باقلوا بدون فر (رمضان)",
        accepted: true

    },
    {
        icon: "https://s.madamcakes.com/s/2023/11/رول-باقلوا-AMZk.png",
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
    if (isParticipated.value) {
        toast(`شما قبلا در این قرعه کشی شرکت نموداید و جایزه شما (${prize.value}) بوده است.`)
        return
    }
    selectedIndex.value = null;
    if (rolling.value) {
        return;
    }

    // result.value = Math.floor(Math.random() * prizeList.value.length);
    result.value = acceptedIndex.value;
    roll(result.value);
},
    roll = (result) => {
        rolling.value = true;
        wheelDeg.value = wheelDeg.value - wheelDeg.value % 360 + 9 * 360 + (360 - 360 / prizeList.value.length * result);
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
            sendCookieDataToParent({
                prizeName: prize.value,
                lottorySlug: lottorySlug.value,
                participated: true
            });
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

const sendCookieDataToParent = (cookieData) => {
    window.parent.postMessage(cookieData, 'https://madamcakes.com');
}

</script>

<template>
    <main class="lottory-container">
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
    background: #F0F0F0;

    .setting {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .wheel-wrapper {
        width: 500px;
        height: 500px;
        position: relative;

        .wheel-pointer {
            width: 60px;
            height: 60px;
            border-radius: 1000px;
            background: #0090B4;
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            line-height: 60px;
            z-index: 10;
            cursor: pointer;
            color: #E2E1E1;

            &::after {
                content: "";
                position: absolute;
                top: -32px;
                left: 50%;
                border-width: 0 8px 40px;
                border-style: solid;
                border-color: transparent transparent #0090B4;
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
                width: 250px;
                height: 250px;

                .prize-item {
                    position: relative;
                    width: 100%;
                    height: 100%;
                    transform-origin: bottom;
                    transition: all 0.4s ease-in-out;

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
                        padding: 26px 0 16px 0;
                        transition: all 0.4s ease-in-out;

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

                        img {
                            width: 80px;
                            height: 50px;
                        }
                    }

                    &.selected {
                        &::after {
                            border-width: 0;
                            border-color: transparent;

                        }

                        .prize-name {
                            .text {
                                color: #FF1694;
                                font-weight: 700;
                            }

                            &::before {
                                content: "";
                                position: absolute;
                                top: -20px;
                                left: 50%;
                                transform: translateX(-50%);
                                border-width: 270px 138px 0;
                                border-style: solid;
                                border-color: #0090B4 transparent;
                                z-index: -1;

                            }
                        }
                    }
                }
            }
        }

        @media (max-width: 768px) {
            width: 400px;
            height: 400px;

            .wheel-bg {
                .prize-item-wrapper {
                    width: 200px;
                    height: 200px;

                    .prize-item {

                        &::after {
                            border-width: 10px 2px 100px;
                        }

                        .prize-name {
                            .text {
                                font-size: 12px;
                            }

                        }

                        .prize-icon {
                            img {
                                width: 50px;
                                height: 40px;
                            }
                        }

                        &.selected {
                            &::after {
                                border-width: 0;
                                border-color: transparent;
                            }

                            .prize-name {
                                .text {
                                    font-weight: 600;
                                }

                                &::before {
                                    transform: translateX(-50%);
                                    border-width: 210px 100px 0;
                                }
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
        min-height: 75px;

        .title {
            font-weight: 600;
        }

        .text {
            color: #FF1694;
            font-size: 18px;
            font-weight: 600;
        }
    }

    @media (max-width: 576px) {
        padding: 24px 0;

        .wheel-wrapper {
            width: 300px;
            height: 300px;

            .wheel-bg {
                .prize-item-wrapper {
                    width: 150px;
                    height: 150px;

                    .prize-item {
                        &::after {
                            border-width: 10px 2px 80px;
                        }

                        .prize-name {
                            padding: 10px 0 5px 0;

                            .text {
                                font-size: 10px;
                            }
                        }

                        .prize-icon {
                            img {
                                width: 40px;
                                height: 40px;
                            }
                        }

                        &.selected {

                            .prize-name {
                                .text {
                                    font-weight: 800;
                                    font-size: 10px;
                                }

                                &::before {
                                    border-width: 160px 85px 0;
                                }
                            }
                        }
                    }
                }
            }
        }

        .display-result {
            padding: 12px 0;
            gap: 6px;
            min-height: 60px;
            width: 100%;

            .text {
                font-size: 14px;
                font-weight: 500;
            }
        }
    }
}
</style>