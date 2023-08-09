workspace {

    model {
        user = person "User" "A user of my software system."
        company = person "Company" "A company that has owend the system."
        LSP = softwareSystem "LSP" "Loghman Solutions Platform."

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
        company -> LSP "Owend and manage the"

        LSP -> smsSystem "Call api of"
        LSP -> emailSystem "Call api of"

        LSP -> debuggingSystems "Send and store debugging data"
        LSP -> sentry "Send debugging data to"
        LSP -> telescope "Store date in"

        LSP -> aiSystems "Use api of"
        LSP -> chatGPT "Call api of"

        LSP -> paymentGatewaySystem "Call api of"
        LSP -> zarinPal "Call api of"

        LSP -> videoStreamingSystem "Call api of"
        LSP -> kavimo "Store Video and Stream on"
        LSP -> arvanCloud "Store Video and Stream on"

        LSP -> linkShortenerSystem "Call api of"
        LSP -> zaya "Call api of"

        monitoringSystems -> LSP "Watch and Monitor of"
        cloudNS -> LSP "Monitor DNS Layer of"
        uptimeRobot -> LSP "Monitor http status of"
        netNegar -> LSP "Monitor http status of"
    }

    views {
        systemLandscape "SystemContext" {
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
        container aiSystems {
            include *
            autoLayout
        }
        styles {
            element "Software System" {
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
        }
    }
}
