(function() {
    'use strict';

    // PWA Initialization and Management
    class PWAManager {
        constructor() {
            this.deferredPrompt = null;
            this.isInstalled = false;
            this.init();
        }

        init() {
            this.registerServiceWorker();
            this.setupInstallPrompt();
            this.setupPushNotifications();
            this.setupOfflineHandling();
            this.setupAppUpdates();
        }

        // Register Service Worker
        async registerServiceWorker() {
            if ('serviceWorker' in navigator) {
                try {
                    const registration = await navigator.serviceWorker.register('/wp-content/themes/glauss-child/assets/js/service-worker.js', {
                        scope: '/'
                    });

                    console.log('Service Worker registered successfully:', registration);

                    // Handle service worker updates
                    registration.addEventListener('updatefound', () => {
                        const newWorker = registration.installing;
                        newWorker.addEventListener('statechange', () => {
                            if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                                this.showUpdateAvailable();
                            }
                        });
                    });

                } catch (error) {
                    console.error('Service Worker registration failed:', error);
                }
            }
        }

        // Setup Install Prompt
        setupInstallPrompt() {
            // Listen for beforeinstallprompt event
            window.addEventListener('beforeinstallprompt', (e) => {
                console.log('PWA: Install prompt available');
                e.preventDefault();
                this.deferredPrompt = e;
                this.showInstallButton();
            });

            // Listen for app installed event
            window.addEventListener('appinstalled', () => {
                console.log('PWA: App installed successfully');
                this.isInstalled = true;
                this.hideInstallButton();
                this.trackInstallation();
            });

            // Check if already installed
            if (window.matchMedia('(display-mode: standalone)').matches || 
                window.navigator.standalone === true) {
                this.isInstalled = true;
                console.log('PWA: App is running in standalone mode');
            }
        }

        // Show install button
        showInstallButton() {
            let installButton = document.getElementById('pwa-install-button');
            
            if (!installButton) {
                installButton = this.createInstallButton();
                document.body.appendChild(installButton);
            }

            installButton.style.display = 'block';
            installButton.addEventListener('click', () => this.promptInstall());
        }

        // Create install button
        createInstallButton() {
            const button = document.createElement('button');
            button.id = 'pwa-install-button';
            button.className = 'pwa-install-btn';
            button.innerHTML = `
                <i class="fas fa-download" aria-hidden="true"></i>
                <span>Install App</span>
            `;
            button.setAttribute('aria-label', 'Install SHIPA app');
            button.style.cssText = `
                position: fixed;
                bottom: 20px;
                right: 20px;
                background: #000;
                color: white;
                border: none;
                border-radius: 25px;
                padding: 12px 20px;
                font-size: 14px;
                font-weight: 600;
                cursor: pointer;
                z-index: 1000;
                display: none;
                align-items: center;
                gap: 8px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
                transition: all 0.3s ease;
                min-width: 44px;
                min-height: 44px;
            `;

            // Add hover effects
            button.addEventListener('mouseenter', () => {
                button.style.transform = 'translateY(-2px)';
                button.style.boxShadow = '0 6px 16px rgba(0, 0, 0, 0.4)';
            });

            button.addEventListener('mouseleave', () => {
                button.style.transform = 'translateY(0)';
                button.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.3)';
            });

            return button;
        }

        // Hide install button
        hideInstallButton() {
            const installButton = document.getElementById('pwa-install-button');
            if (installButton) {
                installButton.style.display = 'none';
            }
        }

        // Prompt installation
        async promptInstall() {
            if (!this.deferredPrompt) return;

            try {
                this.deferredPrompt.prompt();
                const { outcome } = await this.deferredPrompt.userChoice;
                
                console.log('PWA: Install prompt outcome:', outcome);
                
                if (outcome === 'accepted') {
                    this.trackInstallAccepted();
                } else {
                    this.trackInstallDismissed();
                }

                this.deferredPrompt = null;
                this.hideInstallButton();
            } catch (error) {
                console.error('PWA: Install prompt error:', error);
            }
        }

        // Setup Push Notifications
        async setupPushNotifications() {
            if (!('Notification' in window) || !('serviceWorker' in navigator)) {
                console.log('PWA: Push notifications not supported');
                return;
            }

            // Check current permission
            if (Notification.permission === 'granted') {
                console.log('PWA: Notifications already granted');
                this.subscribeToNotifications();
            } else if (Notification.permission === 'default') {
                // Show notification permission prompt after user interaction
                this.setupNotificationPrompt();
            }
        }

        // Setup notification permission prompt
        setupNotificationPrompt() {
            // Create notification prompt
            const notificationPrompt = document.createElement('div');
            notificationPrompt.id = 'notification-prompt';
            notificationPrompt.className = 'notification-prompt';
            notificationPrompt.innerHTML = `
                <div class="notification-prompt-content">
                    <div class="notification-prompt-icon">
                        <i class="fas fa-bell" aria-hidden="true"></i>
                    </div>
                    <div class="notification-prompt-text">
                        <h4>Stay Updated</h4>
                        <p>Get notified about new arrivals and exclusive offers</p>
                    </div>
                    <div class="notification-prompt-actions">
                        <button class="btn-allow">Allow</button>
                        <button class="btn-dismiss">Not Now</button>
                    </div>
                </div>
            `;

            // Add styles
            notificationPrompt.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: white;
                border-radius: 12px;
                box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
                padding: 20px;
                max-width: 320px;
                z-index: 1001;
                display: none;
                animation: slideInRight 0.3s ease;
            `;

            // Add event listeners
            const allowBtn = notificationPrompt.querySelector('.btn-allow');
            const dismissBtn = notificationPrompt.querySelector('.btn-dismiss');

            allowBtn.addEventListener('click', () => {
                this.requestNotificationPermission();
                notificationPrompt.remove();
            });

            dismissBtn.addEventListener('click', () => {
                notificationPrompt.remove();
                localStorage.setItem('notification-prompt-dismissed', Date.now());
            });

            // Show prompt after delay if not recently dismissed
            const lastDismissed = localStorage.getItem('notification-prompt-dismissed');
            const daysSinceDismissed = lastDismissed ? (Date.now() - parseInt(lastDismissed)) / (1000 * 60 * 60 * 24) : 999;

            if (daysSinceDismissed > 7) {
                setTimeout(() => {
                    document.body.appendChild(notificationPrompt);
                    notificationPrompt.style.display = 'block';
                }, 5000);
            }
        }

        // Request notification permission
        async requestNotificationPermission() {
            try {
                const permission = await Notification.requestPermission();
                
                if (permission === 'granted') {
                    console.log('PWA: Notification permission granted');
                    this.subscribeToNotifications();
                    this.trackNotificationPermission('granted');
                } else {
                    console.log('PWA: Notification permission denied');
                    this.trackNotificationPermission('denied');
                }
            } catch (error) {
                console.error('PWA: Notification permission error:', error);
            }
        }

        // Subscribe to push notifications
        async subscribeToNotifications() {
            try {
                const registration = await navigator.serviceWorker.ready;
                const subscription = await registration.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey: this.urlBase64ToUint8Array('YOUR_VAPID_PUBLIC_KEY') // Replace with actual VAPID key
                });

                console.log('PWA: Push subscription successful:', subscription);
                
                // Send subscription to server
                await this.sendSubscriptionToServer(subscription);
            } catch (error) {
                console.error('PWA: Push subscription failed:', error);
            }
        }

        // Setup offline handling
        setupOfflineHandling() {
            // Listen for online/offline events
            window.addEventListener('online', () => {
                console.log('PWA: Back online');
                this.hideOfflineMessage();
                this.syncOfflineData();
            });

            window.addEventListener('offline', () => {
                console.log('PWA: Gone offline');
                this.showOfflineMessage();
            });

            // Check initial state
            if (!navigator.onLine) {
                this.showOfflineMessage();
            }
        }

        // Show offline message
        showOfflineMessage() {
            let offlineMessage = document.getElementById('offline-message');
            
            if (!offlineMessage) {
                offlineMessage = document.createElement('div');
                offlineMessage.id = 'offline-message';
                offlineMessage.className = 'offline-message';
                offlineMessage.innerHTML = `
                    <div class="offline-content">
                        <i class="fas fa-wifi-slash" aria-hidden="true"></i>
                        <span>You're offline. Some features may be limited.</span>
                    </div>
                `;
                offlineMessage.style.cssText = `
                    position: fixed;
                    top: 0;
                    left: 0;
                    right: 0;
                    background: #ffc107;
                    color: #212529;
                    padding: 12px;
                    text-align: center;
                    z-index: 1002;
                    font-size: 14px;
                    font-weight: 500;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
                `;
                document.body.appendChild(offlineMessage);
            }

            offlineMessage.style.display = 'block';
        }

        // Hide offline message
        hideOfflineMessage() {
            const offlineMessage = document.getElementById('offline-message');
            if (offlineMessage) {
                offlineMessage.style.display = 'none';
            }
        }

        // Setup app updates
        setupAppUpdates() {
            if ('serviceWorker' in navigator) {
                navigator.serviceWorker.addEventListener('controllerchange', () => {
                    console.log('PWA: New service worker activated');
                    window.location.reload();
                });
            }
        }

        // Show update available notification
        showUpdateAvailable() {
            const updateNotification = document.createElement('div');
            updateNotification.className = 'update-notification';
            updateNotification.innerHTML = `
                <div class="update-content">
                    <span>A new version is available!</span>
                    <button class="update-btn">Update</button>
                    <button class="dismiss-btn">×</button>
                </div>
            `;
            updateNotification.style.cssText = `
                position: fixed;
                bottom: 20px;
                left: 20px;
                right: 20px;
                background: #007cba;
                color: white;
                padding: 16px;
                border-radius: 8px;
                z-index: 1001;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            `;

            const updateBtn = updateNotification.querySelector('.update-btn');
            const dismissBtn = updateNotification.querySelector('.dismiss-btn');

            updateBtn.addEventListener('click', () => {
                this.applyUpdate();
                updateNotification.remove();
            });

            dismissBtn.addEventListener('click', () => {
                updateNotification.remove();
            });

            document.body.appendChild(updateNotification);
        }

        // Apply service worker update
        applyUpdate() {
            if ('serviceWorker' in navigator) {
                navigator.serviceWorker.getRegistration().then((registration) => {
                    if (registration && registration.waiting) {
                        registration.waiting.postMessage({ type: 'SKIP_WAITING' });

})();   }nager();
 w PWAMa     ne
    else {  });
    }
      ;()PWAManager   new         () => {
 , ntLoaded'onteer('DOMCistenEventLument.add
        docng') {adie === 'lot.readyStat (documen   ifdy
 n DOM is reaPWA wheialize Init // }

   
           }      }
      
   });       n
       : permissioelt_lab  even              ,
    : 'PWA'rycatego event_                  {
 ermission', _pcationt', 'notifi'eventag(       g       ned') {
  fi!== 'undeag f (typeof gt       i {
     ssion)ermimission(ptionPerckNotifica    tra
           }
     }
 );
             }   ed'
       pt Dismiss Promstall 'Invent_label:          e      ',
    WAcategory: 'P  event_         {
         missed', install_dispwa_, 'g('event'       gta         {
) ed'ndefin'u !== agof gtif (type           issed() {
 allDism   trackInst       }

        }
        });
           
       ccepted' Al Prompt'Instalent_label: ev                   PWA',
 ry: 'tegont_ca        eve   
         ed', {acceptall_a_inst', 'pwgtag('event          
      ') {ned== 'undefig ! gtapeof  if (ty         ted() {
 InstallAccep     track    }

       }
           });
               lled'
  pp Instaabel: 'A   event_l                 
ory: 'PWA',event_categ               {
     ', stallinvent', 'pwa_   gtag('e            {
  ed')'undefinag !== eof gttyp      if (    {
  ion() allatkInst    tracing
    ackytics tr  // Anal   
    }
 }
           
       ror);ver:', er ser toubscriptionend s to sWA: Failed.error('P     console          ror) {
  catch (er   }     ');
    ccessfully server su sent tobscriptionlog('PWA: Sue.    consol          }

                 erver');
 n to sio subscriptndiled to se('Fanew Error      throw               .ok) {
serespon     if (!           });

             tion)
   (subscripN.stringifyJSO body:            },
                         son',
   on/jtiapplicant-Type': 'te'Con                 
       headers: {                  ',
  ethod: 'POST          m         , {
 tion'scrippush-subv1/shipa/json/wp-it fetch('/ = awat response     cons  
         try {          {
   n)bscriptio(sutionToServerbscripync sendSuas   }

             y;
tputArran ou      retur            }
 );
     rCodeAt(ia.chawDatay[i] = ra   outputArr       {
      ) ength; ++i.lData0; i < raw =  (let i       for

     ength);y(rawData.l Uint8Arra newArray =putst out       con     se64);
w.atob(ba windo rawData =       const  

   /_/g, '/');   .replace(           '+')
  ace(/-/g,  .repl              
 padding)e64String + ase64 = (bonst bas    c        );
4) % 4ength % .le64String bas((4 - '='.repeatadding =st p con         ring) {
  ase64Stay(brr64ToUint8A urlBaseons
       ity functiUtil/    /  }

                    }
 }
              rror);
     eiled:',ion fagistratund sync reWA: Backgro.error('Pole      cons           {
   or) atch (err       } c         );
gistered'c reckground syn: Baog('PWA.l  console          
        t');ishlis-sync-w'backgroundegister(c.r.synontrati await regis                   c-cart');
kground-synegister('bac.r.syncstrationit regi    awa           ady;
     reviceWorker.igator.serit nav awation =st registra con                     try {
          ) {
    .prototyperationRegisteWorkerindow.Servicnc' in w& 'syavigator & ner' inWork('service     if       
 ) {fflineData(sync syncOa
        aline datSync off        //      }

        }
 
             });         }
             
       