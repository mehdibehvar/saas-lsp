workspace {

    model {

        properties {
            "structurizr.groupSeparator" "/"
        }

        user = person "User" "A user of my software system."
        company = person "Company" "A company that has owend the system."

        LSP = softwareSystem "LSP" "Loghman Solutions Platform."

        group "paymentGatewaySystem" {
            zarinPal = softwareSystem "ZarinPal" "One of the best payment gateways" "thirdParty"
        }

        group "videoStreamingSystem" {
            kavimo = softwareSystem "Kavimo" "Kavimo video streaming and protection" "thirdParty"
            arvanCloud = softwareSystem "Arvan Cloud" "Arvan Cloud video streaming and protection" "thirdParty"
        }

        group "linkShortenerSystem" {
            zaya = softwareSystem "Zaya" "Fully compatible with zaya" "thirdParty"
        }

        group "notificationSystems" {
            smsSystem = softwareSystem "SMS System" "Use diffrent implemented sms systems." "thirdParty"
            emailSystem = softwareSystem "Email System" "Use diffrent implemented email System." "thirdParty"
        }

        group "debuggingSystems" {
            sentry = softwareSystem "Sentry" "Monitoring Bug and Exception in runtime." "thirdParty"
            telescope = softwareSystem "Telescope" "Monitoring almost everything that happend in application layer on LSP (core)." "thirdParty"
        }

        group "monitoringSystems" {
            cloudNS = softwareSystem "Cloud NS" "Monitor the dns layer of the domain" "thirdParty"
            uptimeRobot = softwareSystem "Uptime Robot" "Monitor http status of the application" "thirdParty"
            netNegar = softwareSystem "Net Negar" "Monitor http status of the application from iran" "thirdParty"
        }

        group "aiSystems"{
            chatGPT = softwareSystem "ChatGPT" "Call ChatGPT api for different purposes such as translation etc..." "thirdParty"
        }

        user -> LSP "Interact with"
        company -> LSP "Owend and manage the"

        LSP -> smsSystem "Call api of"
        LSP -> emailSystem "Call api of"

        LSP -> sentry "Send debugging data to"
        LSP -> telescope "Store date in"

        LSP -> chatGPT "Call api of"

        LSP -> zarinPal "Call api of"

        LSP -> kavimo "Store Video and Stream on"
        LSP -> arvanCloud "Store Video and Stream on"

        LSP -> zaya "Call api of"

        cloudNS -> LSP "Monitor DNS Layer of"
        uptimeRobot -> LSP "Monitor http status of"
        netNegar -> LSP "Monitor http status of"
    }

    views {
        systemLandscape "SystemContext" {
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
            element "Group:paymentGatewaySystem" {
                color #EFAB24
            }
            element "Group:videoStreamingSystem" {
                color #094777
            }
            element "Group:linkShortenerSystem" {
                color #EF248A
            }
            element "Group:notificationSystems" {
                color #7211BD
            }
            element "Group:debuggingSystems" {
                color #BD1111
            }
            element "Group:monitoringSystems" {
                color #47BD11
            }
            element "Group:aiSystems" {
                color #1AF6E7
            }
            element "Person" {
                shape person
                background #39065D
                color #ffffff
            }
        }
    }
}
