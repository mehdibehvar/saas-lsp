workspace {

    model {
        user = person "User" "A user of my software system."
        LSP = softwareSystem "LSP" "Loghman Solutions Platform." {
            lspCorePanel = container "LSP Core Panel" "All api, user admin and panel implemented here"
            group "Clients" {
                webClient = container "Web Client" "Web Client that call api gateway""" "browser"
                mobileClient = container "Mobile Client" "Mobile Clients that might be: native, pwa, flutter etc...""" "mobile"
                tvClient = container "TV Client" "We use TV OS Client" "" "browser"
            }
            apiGateway = container "API Gateway" "All Client request should pass this layer"
            mainDB = container "Main DB" "This databse is used for store all application data" "" "database"
        }

        paymentGatewaySystem = softwareSystem "Payment Gateway System" "Use amount of best payment gateways" "thirdParty" {
            zarinPal = container "ZarinPal" "One of the best payment gateways" "thirdParty"
        }

        videoStreamingSystem = softwareSystem "Video Streaming System" "Video streamin services" "thirdParty" {
            kavimo = container "Kavimo" "Kavimo video streaming and protection" "thirdParty"
            arvanCloud = container "Arvan Cloud" "Arvan Cloud video streaming and protection" "thirdParty"
        }

        linkShortenerSystem = softwareSystem "Link Shortener System" "Video streamin services" "thirdParty" {
            zaya = container "Zaya" "Fully compatible with zaya" "thirdParty"
        }

        notificationSystems = softwareSystem "Notification Systems" "Send Notifcation using this services" "thirdParty" {
            smsSystem = container "SMS System" "Use diffrent implemented sms systems." "thirdParty"
            emailSystem = container "Email System" "Use diffrent implemented email System." "thirdParty"
        }

        debuggingSystems = softwareSystem "Debugging Systems" "Use diffrent dibugging system at the same time" "thirdParty" {
            sentry = container "Sentry" "Monitoring Bug and Exception in runtime." "thirdParty"
            telescope = container "Telescope" "Monitoring almost everything that happend in application layer on LSP (core)." "thirdParty"
            debuggingDB = container "Debugging DB" "This databse is used for debugging tools data" "" "database"
        }

        monitoringSystems = softwareSystem "Monitoring Systems" "Monitoring systems that has watch diffrent things" "thirdParty" {
            cloudNS = container "Cloud NS" "Monitor the dns layer of the domain" "thirdParty"
            uptimeRobot = container "Uptime Robot" "Monitor http status of the application" "thirdParty"
            netNegar = container "Net Negar" "Monitor http status of the application from iran" "thirdParty"
        }

        aiSystems = softwareSystem "AI Systems" "Use AI Systems in diffrent place of application" "thirdParty" {
            chatGPT = container "ChatGPT" "Call ChatGPT api for different purposes such as translation etc..." "thirdParty"
        }

        user -> LSP "Interact with"
        user -> webClient "Interact with"
        user -> mobileClient "Interact with"
        user -> tvClient "Interact with"

        webClient -> apiGateway "Send request to"
        mobileClient -> apiGateway "Send request to"
        tvClient -> apiGateway "Send request to"
        lspCorePanel -> mainDB "Read and Write data to"

        apiGateway -> lspCorePanel "Mapping request to correct endpoint"

        webClient -> debuggingSystems "Send debugging data to"
        mobileClient -> debuggingSystems "Send debugging data to"
        tvClient -> debuggingSystems "Send debugging data to"
        lspCorePanel -> debuggingSystems "Send debugging data to"
        apiGateway -> debuggingSystems "Send debugging data to"

        LSP -> sentry "Send debugging data to"
        LSP -> telescope "Store various of date in"
        telescope -> debuggingDB "Read and Write data to"

        lspCorePanel -> notificationSystems "Call api of"
        LSP -> smsSystem "Call api of"
        LSP -> emailSystem "Call api of"

        lspCorePanel -> aiSystems "Use api of"
        LSP -> chatGPT "Call api of"

        lspCorePanel -> paymentGatewaySystem "Call api of"
        LSP -> zarinPal "Call api of"

        lspCorePanel -> videoStreamingSystem "Call api of"
        LSP -> kavimo "Store Video and Stream on"
        LSP -> arvanCloud "Store Video and Stream on"

        lspCorePanel -> linkShortenerSystem "Call api of"
        LSP -> zaya "Call api of"

        monitoringSystems -> lspCorePanel "Watch and Monitor of"
        monitoringSystems -> webClient "Watch and Monitor of"
        monitoringSystems -> apiGateway "Watch and Monitor of"

        cloudNS -> LSP "Monitor DNS Layer of"
        uptimeRobot -> LSP "Monitor http status of"
        netNegar -> LSP "Monitor http status of"
    }

    views {
        systemLandscape "SystemContext" {
            include *
            autoLayout
        }
        container LSP {
            include *
            autoLayout
        }
        container paymentGatewaySystem {
            include *
            autoLayout
        }
        container videoStreamingSystem {
            include *
            autoLayout
        }
        container linkShortenerSystem {
            include *
            autoLayout
        }
        container notificationSystems {
            include *
            autoLayout
        }
        container debuggingSystems {
            include *
            autoLayout
        }
        container monitoringSystems {
            include *
            autoLayout
        }
        container aiSystems {
            include *
            autoLayout
        }
        styles {
            element "Software System" {
                background #1168bd
                color #ffffff
            }
            element "lspCorePanel" {
                background #1168bd
                color #ffffff
            }
            element "thirdParty" {
                background #3C3E3F
                shape RoundedBox
            }
            element "Person" {
                shape person
                background #39065D
                color #ffffff
            }
            element "database" {
                shape Cylinder
                background brown
                color #ffffff
            }
            element "browser" {
                shape WebBrowser
                background green
                color #ffffff
            }
            element "mobile" {
                shape MobileDeviceLandscape
                background green
                color #ffffff
            }
        }
    }
}
