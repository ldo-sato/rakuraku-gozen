<?php if(CONFIRM == 0): ?>
          <form class="form-horizontal contact-form h-adr" action="index.php" method="post">
            <input type="hidden" class="p-country-name" value="Japan">
  <?php if(PAGE == 'entry-sample'): ?>
            <div class="form-group">
            <label for="inputCompany" class="col-md-3 control-label">法人名（施設名）</label>
              <div class="col-md-9">
                <input type="text" class="form-control" id="inputCompany" name="法人名"  value="<?php echo $company; ?>" placeholder="法人名（施設名）を入力してください">
              </div>
            </div>
            <div class="form-group">
            <label for="inputName" class="col-md-3 control-label">ご担当者様(お名前)<span class="require">※必須</span></label>
              <div class="col-md-9">
                <input type="text" class="form-control" id="inputName" name="お名前" required="required" value="<?php echo $name; ?>" placeholder="ご担当者様のお名前を入力してください">
                <?php if($sended && $name == ''): ?><span class="form-error">この項目は必須項目です。</span><?php endif; ?>
              </div>
            </div>
            <div class="form-group">
              <label for="inputTel" class="col-md-3 control-label">電話番号<span class="require">※必須</span></label>
              <div class="col-md-9">
                <input type="text" class="form-control" id="inputTel" name="電話番号" required="required" value="<?php echo $tel; ?>" placeholder="ご連絡先の電話番号を入力してください">
                <?php if($sended && $tel == ''): ?><span class="form-error">この項目は必須項目です。</span><?php endif; ?>
              </div>
            </div>
            <div class="form-group">
              <label for="inputEmail" class="col-md-3 control-label">メールアドレス<span class="require">※必須</span></label>
              <div class="col-md-9">
                <input type="email" class="form-control" id="inputEmail" name="Email" required="required" value="<?php echo $email; ?>" placeholder="メールアドレスを入力してください">
                <?php if($sended && $email == ''): ?><span class="form-error">この項目は必須項目です。</span><?php endif; ?>
              </div>
            </div>
  <?php else: // 無料試食以外なら ?>
            <div class="form-group">
            <label for="inputCompany" class="col-md-3 control-label">法人名（施設名）</label>
              <div class="col-md-9">
                <input type="text" class="form-control" id="inputCompany" name="法人名" value="<?php echo $company; ?>">
              </div>
            </div>
            <div class="form-group">
            <label for="inputName" class="col-md-3 control-label">ご担当者様(お名前)<span class="require">※必須</span></label>
              <div class="col-md-9">
                <input type="text" class="form-control" id="inputName" name="お名前" required="required" value="<?php echo $name; ?>">
                <?php if($sended && $name == ''): ?><span class="form-error">この項目は必須項目です。</span><?php endif; ?>
              </div>
            </div>
            <div class="form-group">
            <label for="inputYomi" class="col-md-3 control-label">ご担当者様(お名前ふりがな)</label>
              <div class="col-md-9">
                <input type="text" class="form-control" id="inputYomi" name="ふりがな" value="<?php echo $yomi; ?>">
              </div>
            </div>
            <div class="form-group">
              <label for="inputTel" class="col-md-3 control-label">電話番号<span class="require">※必須</span></label>
              <div class="col-md-9">
                <input type="text" class="form-control" id="inputTel" name="電話番号" required="required" value="<?php echo $tel; ?>">
              </div>
            </div>
            <div class="form-group">
              <label for="inputEmail" class="col-md-3 control-label">メールアドレス<span class="require">※必須</span></label>
              <div class="col-md-9">
                <input type="email" class="form-control" id="inputEmail" name="Email" required="required" value="<?php echo $email; ?>">
                <?php if($sended && $email == ''): ?><span class="form-error">この項目は必須項目です。</span><?php endif; ?>
              </div>
            </div>
<?php endif; ?>

            <div class="form-group">
              <label for="inputMessege" class="col-md-3 control-label">質問・お問い合わせ<?php if(PAGE == 'contact'): ?><span class="require">※必須</span><?php endif; ?></label>
              <div class="col-md-9">
                <textarea class="form-control" id="inputMessege" rows="10" name="質問・お問い合わせ"><?php echo $message; ?></textarea>
              </div>
            </div>
            <div class="form-group">
              <div class="col-sm-offset-3 col-sm-9">
                <div class="checkbox">
                  <label>
                    <input type="checkbox" name="個人情報の取り扱いに同意" required="required" id="agree"<?php if(isset($_POST['個人情報の取り扱いに同意'])){ echo '  checked="checked"'; } ?>> 個人情報の取り扱いについて同意して入力内容を送信する
                  </label>
                </div>
              </div>
            </div>
            <div class="spacer spacer-20"></div>
            <div class="form-group">
              <div class="col-sm-offset-3 col-sm-9">
                <button type="submit" class="btn btn-default" id="submit">入力内容の確認</button>
              </div>
            </div>
          </form>

          <div id="privacy">
            <h2 class="heading-level-2">プライバシーポリシー</h2>
            <h3 class="heading-level-3">個人情報の取り扱いについて</h3>
            <p>アイサービス株式会社（以下弊社、という）は、高齢者向けの配食を主なサービスとし、その中で個人情報をはじめとする様々な情報を取り扱っております。<br>
            弊社は、個人情報の取扱いに関する法令、国が定める指針その他の規範を遵守し、個人情報保護に関する重要性と社会性を十分認識した上で、弊社独自の「個人情報保護に関するガイドライン」を設定し、以下の取り組みを実施します。<br>
            <br>
            今後、個人情報の適切な取扱を実行し、個人情報を守り、継続的改善に取り組みます。 </p>
            <h3 class="heading-level-3">アイサービス株式会社の個人情報保護に関するガイドライン</h3>
            <ol>
              <li>個人情報について、管理責任者を設置し、適切な管理を講じます。</li>
              <li>事業上必要な範囲に限定して、適切な手段で個人情報を収集し、その収集時には、収集と利用目的、お客様に対する窓口を明確にします。</li>
              <li>個人情報は、法律に基づく命令等を除いて、収集時に承諾を得た範囲外の利用、第三者への提供、開示等はいたしません。</li>
              <li>個人情報への不正アクセス、個人情報の紛失、破壊、改ざん及び漏洩等、個人情報に関するリスクに対しては、社内規程を整備し、是正するための合理的な安全対策を講じます。</li>
              <li>委託された業務に含まれる個人情報は、利用する目的と範囲、本人の同意内容を確認した上で利用・管理します。また個人情報を取り扱う業務を他の企業に委託する場合も、適切な契約や指導、管理をします。</li>
              <li>個人情報の開示、訂正、追加又は削除、利用の停止、消去又は第三者への提供の停止、苦情及び相談の申し出を希望される場合は、以下のお問合せ窓口までご連絡いただければ、合理的な範囲で速やかに対応します。</li>
            </ol>
            <h3 class="heading-level-3">Google Analyticsの利用について</h3>
            <p>当サイトでは、サイトの利用状況を把握するためにGoogle Analyticsを利用しております。Google Analyticsでは、ウェブブラウザに保存される情報であるクッキー（cookie）を使用し個人を特定する情報を含まずにログを収集します。なお、Google Analyticsの利用により収集されるログはGoogle社のプライバシーポリシーに基づいて管理されます。利用者は、本サイトを利用することで、上記方法および目的においてGoogleが行うこうしたデータ処理につき許可を与えたものとみなします。<br>
            Google Analyticsについて、およびGoogle社のプライバシーポリシーについては以下をご覧ください。</p>
            <p>ユーザーが Google パートナーのサイトやアプリを使用する際の Google によるデータ使用<br>
              <a href="https://www.google.com/intl/ja/policies/privacy/partners/" target="_blank">www.google.com/intl/ja/policies/privacy/partners/</a></p>
          </div>
<?php else: // 確認画面 ?>
          <h2 class="heading-level-2">入力内容をご確認ください。</h2>
          <p>この内容で送信する場合は、「入力内容の送信」ボタンを押してください。</p>
          <div class="spacer spacer-20"></div>
          <form class="form-horizontal confirm" action="index.php" method="post">
            <input type="hidden" class="p-country-name" value="Japan">
            <?php if($company): ?>
            <div class="form-group">
            <label for="inputCompanyName" class="col-md-3 control-label">法人名（施設名）</label>
              <div class="col-md-9">
                <p class="form-control-static"><?php echo $company; ?></p>
                <input type="hidden" name="法人名" value="<?php echo $company; ?>">
              </div>
            </div>
            <?php endif; ?>
            <div class="form-group">
            <label for="inputName" class="col-md-3 control-label">ご担当者様(お名前)</label>
              <div class="col-md-9">
                <p class="form-control-static"><?php echo $name; ?></p>
                <input type="hidden" name="お名前" value="<?php echo $name; ?>">
              </div>
            </div>
            <?php if($yomi): ?>
            <div class="form-group">
            <label for="inputName" class="col-md-3 control-label">ご担当者様(お名前ふりがな)</label>
              <div class="col-md-9">
                <p class="form-control-static"><?php echo $yomi; ?></p>
                <input type="hidden" name="ふりがな" value="<?php echo $yomi; ?>">
              </div>
            </div>
            <?php endif; ?>
            <div class="form-group">
              <label for="inputTel" class="col-md-3 control-label">電話番号</label>
              <div class="col-md-9">
                <p class="form-control-static"><?php echo $tel; ?></p>
                <input type="hidden" name="電話番号" value="<?php echo $tel; ?>">
              </div>
            </div>
            <?php if($post): ?>
            <div class="form-group">
              <label for="inputPost" class="col-md-3 control-label">郵便番号</label>
              <div class="col-md-9">
                <p class="form-control-static"><?php echo $post; ?></p>
                <input type="hidden" name="郵便番号" value="<?php echo $post; ?>">
              </div>
            </div>
            <?php endif; ?>
            <?php if($address): ?>
            <div class="form-group">
              <label for="inputAddress" class="col-md-3 control-label">住所</label>
              <div class="col-md-9">
                <p class="form-control-static"><?php echo $address; ?></p>
                <input type="hidden" name="住所" value="<?php echo $address; ?>">
              </div>
            </div>
            <?php endif; ?>
            <div class="form-group">
              <label for="inputEmail" class="col-md-3 control-label">メールアドレス</label>
              <div class="col-md-9">
                <p class="form-control-static"><?php echo $email; ?></p>
                <input type="hidden" name="Email" value="<?php echo $email; ?>">
              </div>
            </div>
            <?php if($cook): ?>
            <div class="form-group">
              <label class="col-md-3 control-label">現在の食事形態は？</label>
              <div class="col-md-9">
                <p class="form-control-static"><?php echo implode(',', (array) $cook); ?></p>
                <?php foreach ((array)$cook as $key => $value): ?>
                  <input type="hidden" name="cook[]" value="<?php echo $value; ?>">
                <?php endforeach; ?>
              </div>
            </div>
            <?php endif; ?>
            <?php if($facility): ?>
            <div class="form-group">
              <label class="col-md-3 control-label">施設形態は？</label>
              <div class="col-md-9">
                <p class="form-control-static"><?php echo implode(',', (array) $facility); ?></p>
                <?php foreach ((array)$facility as $key => $value): ?>
                  <input type="hidden" name="facility[]" value="<?php echo $value; ?>">
                <?php endforeach; ?>
              </div>
            </div>
            <?php endif; ?>
            <?php if($season): ?>
            <div class="form-group">
              <label class="col-md-3 control-label">導入時期は？</label>
              <div class="col-md-9">
                <p class="form-control-static"><?php echo $season; ?></p>
                <input type="hidden" name="season" value="<?php echo $season; ?>">
              </div>
            </div>
            <?php endif; ?>
            <?php if($message): ?>
            <div class="form-group">
              <label for="inputMessege" class="col-md-3 control-label">質問・お問い合わせ</label>
              <div class="col-md-9">
                <p class="form-control-static"><?php echo nl2br($message); ?></p>
                <input type="hidden" name="質問・お問い合わせ" value="<?php echo $message; ?>">
              </div>
            </div>
            <?php endif; ?>
            <input type="hidden" name="個人情報の取り扱いに同意" value="1">
            <div class="spacer spacer-20"></div>
            <div class="form-group">
              <div class="col-sm-offset-3 col-sm-9">
                <button type="submit" class="btn btn-modi" id="submit" name="modi">入力内容の修正</button><button type="submit" class="btn btn-default" id="submit" name="送信確認">入力内容の送信</button>
              </div>
            </div>
          </form>
<?php endif; ?>