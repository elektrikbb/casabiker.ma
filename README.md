# Background

I made this website as a favor for my friend who is also our local bicycle mechanics garage. Since it is free and not meant to be seen by more than 100 000 people locally I didn't bother much about security wise. No **Cloud-flare protection**4 and no **Web Application Firewall (WAF)** or an **Intrusion Detection/Prevention System (IDS/IPS).**

---

# Architecture

![](readme%20media/Pasted%20image%2020261130200705.png)

# What I learned

1. Configuring httpd daemon.
2. Configuring .httaccess.
3. The difference between a full-fledged http server such as APACHE and nginx vs using PHP -S built in development server.
4. Configuring ngrok's yaml dotfile.
5. Creating a custom PHP cache router when working with PHP -S to save bandwidth.
6. setfacl and basics of sysadmin
